<?php

namespace App\Http\Controllers\Institute;

use App\Models\Invitation;
use App\Support\Notify;
use Illuminate\Http\Request;

class QueryController extends Controller
{
    public function index()
    {
        $queries = $this->institute()->queries()->with('invitation')
            ->withCount(['messages as unread_count' => fn ($q) => $q->whereNull('read_at')->where('user_id', '!=', auth()->id())])
            ->latest('last_message_at')->paginate(20);

        return view('institute.queries.index', ['queries' => $queries]);
    }

    public function create(Invitation $invitation)
    {
        $this->recipientFor($invitation);

        return view('institute.queries.create', ['invitation' => $invitation->load('game'), 'invitations' => collect()]);
    }

    /** A general question, optionally linked to one of the invitations this institute received. */
    public function createGeneral()
    {
        return view('institute.queries.create', ['invitation' => null, 'invitations' => $this->receivedInvitations()]);
    }

    public function storeGeneral(Request $request)
    {
        $invitationId = $request->integer('invitation_id') ?: null;
        if ($invitationId) {
            abort_unless($this->receivedInvitations()->contains('id', $invitationId), 403);
        }

        return $this->saveQuery($request, $invitationId ? Invitation::find($invitationId) : null);
    }

    public function store(Request $request, Invitation $invitation)
    {
        $this->recipientFor($invitation);

        return $this->saveQuery($request, $invitation);
    }

    protected function saveQuery(Request $request, ?Invitation $invitation)
    {
        $data = $request->validate(['subject' => ['required', 'string', 'max:200'], 'body' => ['required', 'string', 'max:3000']]);

        $query = $this->institute()->queries()->create([
            'invitation_id' => $invitation?->id,
            'subject' => $data['subject'],
            'status' => 'open',
            'last_message_at' => now(),
        ]);
        $query->messages()->create(['user_id' => auth()->id(), 'body' => $data['body']]);

        Notify::admins('New query'.($invitation ? ': '.$invitation->reference_no : ' (general)'), "{$this->institute()->name}: {$data['subject']}", route('admin.queries.show', $query));

        return redirect()->route('institute.queries.show', $query->id)->with('success', 'Your query has been sent to FBISE.');
    }

    protected function receivedInvitations()
    {
        return Invitation::published()
            ->whereHas('recipients', fn ($q) => $q->where('institute_id', $this->institute()->id))
            ->latest('published_at')->get(['id', 'reference_no', 'subject']);
    }

    public function show(int $query)
    {
        $thread = $this->institute()->queries()->with(['messages.user', 'invitation.game', 'institute'])->findOrFail($query);
        $thread->messages()->whereNull('read_at')->where('user_id', '!=', auth()->id())->update(['read_at' => now()]);

        return view('shared.query-thread', [
            'thread' => $thread,
            'replyRoute' => route('institute.queries.reply', $thread->id),
            'backRoute' => route('institute.queries.index'),
        ]);
    }

    public function reply(Request $request, int $query)
    {
        $thread = $this->institute()->queries()->findOrFail($query);
        abort_if($thread->status === 'closed', 422, 'This query has been closed by FBISE. Please open a new query.');
        $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);
        $thread->messages()->create(['user_id' => auth()->id(), 'body' => $data['body']]);
        $thread->update(['status' => 'open', 'last_message_at' => now()]);
        Notify::admins('Query follow-up'.($thread->invitation ? ': '.$thread->invitation->reference_no : ''), "{$this->institute()->name}: {$thread->subject}", route('admin.queries.show', $thread));

        return back()->with('success', 'Message sent.');
    }
}
