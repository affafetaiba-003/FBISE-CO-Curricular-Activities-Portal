<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvitationQuery;
use App\Support\Notify;
use Illuminate\Http\Request;

class QueryController extends Controller
{
    public function index(Request $request)
    {
        $queries = InvitationQuery::with(['institute', 'invitation'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->whereNull('read_at')->where('user_id', '!=', auth()->id())])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByRaw("case when status = 'open' then 0 else 1 end")
            ->latest('last_message_at')->paginate(25)->withQueryString();

        return view('admin.queries.index', ['queries' => $queries]);
    }

    public function show(InvitationQuery $query)
    {
        $query->messages()->whereNull('read_at')->where('user_id', '!=', auth()->id())->update(['read_at' => now()]);

        return view('shared.query-thread', [
            'thread' => $query->load(['messages.user', 'institute', 'invitation.game']),
            'replyRoute' => route('admin.queries.reply', $query),
            'backRoute' => route('admin.queries.index'),
        ]);
    }

    public function reply(Request $request, InvitationQuery $query)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:3000'], 'close' => ['nullable', 'boolean']]);
        $query->messages()->create(['user_id' => auth()->id(), 'body' => $data['body']]);
        $query->update(['status' => $request->boolean('close') ? 'closed' : 'answered', 'last_message_at' => now()]);

        Notify::institute($query->institute, 'FBISE replied to your query',
            "Re: {$query->subject}".($query->invitation ? " ({$query->invitation->reference_no})" : ''), route('institute.queries.show', $query));

        return back()->with('success', 'Reply sent.');
    }
}
