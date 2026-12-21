<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportChat;
use App\Support\Audit;
use Illuminate\Http\Request;

class SupportChatController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'open');
        $chats = SupportChat::withCount(['messages as unread_count' => fn ($q) => $q->where('sender', 'visitor')->whereNull('read_at')])
            ->when(in_array($status, ['open', 'closed']), fn ($q) => $q->where('status', $status))
            ->orderByDesc('last_message_at')->paginate(25)->withQueryString();

        return view('admin.support.index', compact('chats', 'status'));
    }

    public function show(SupportChat $chat)
    {
        $chat->messages()->where('sender', 'visitor')->whereNull('read_at')->update(['read_at' => now()]);

        return view('admin.support.show', ['chat' => $chat->load('messages.author')]);
    }

    /** JSON feed so an open admin chat page updates without reloading. */
    public function poll(Request $request, SupportChat $chat)
    {
        $after = (int) $request->query('after', 0);
        $messages = $chat->messages()->with('author')->where('id', '>', $after)->get();
        $chat->messages()->where('sender', 'visitor')->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['messages' => $messages->map(fn ($m) => [
            'id' => $m->id, 'from' => $m->sender, 'body' => $m->body,
            'name' => $m->sender === 'staff' ? ($m->author?->name ?? 'Staff') : $chat->name,
            'time' => $m->created_at->format('d M, h:i A'),
        ])]);
    }

    public function reply(Request $request, SupportChat $chat)
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:2000']]);
        $chat->messages()->create(['sender' => 'staff', 'user_id' => $request->user()->id, 'body' => $data['message']]);
        $chat->update(['last_message_at' => now(), 'status' => 'open']);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('admin.support.show', $chat)->with('success', 'Reply sent.');
    }

    public function close(SupportChat $chat)
    {
        $chat->update(['status' => $chat->status === 'open' ? 'closed' : 'open']);
        Audit::log('support_chat_'.$chat->status, "Support chat with {$chat->name} {$chat->status}", $chat);

        return back()->with('success', 'Conversation '.$chat->status.'.');
    }
}
