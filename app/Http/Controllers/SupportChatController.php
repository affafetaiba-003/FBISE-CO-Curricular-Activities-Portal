<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\SupportChat;
use App\Models\SupportChatMessage;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Public support chat widget. A visitor starts a conversation, receives a private token kept
 * in their browser, and polls for replies written by Sports Directorate staff in the admin panel.
 */
class SupportChatController extends Controller
{
    /** Instant answers from the published FAQs while the visitor types. */
    public function faq(Request $request)
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 3) {
            return response()->json(['results' => []]);
        }
        $words = collect(preg_split('/\s+/', mb_strtolower($q)))->filter(fn ($w) => mb_strlen($w) >= 3)->take(6);

        $results = Faq::where('is_published', true)
            ->where(function ($query) use ($words, $q) {
                $query->where('question', 'like', '%'.$q.'%');
                foreach ($words as $w) {
                    $query->orWhere('question', 'like', '%'.$w.'%')->orWhere('answer', 'like', '%'.$w.'%');
                }
            })->get()
            ->sortByDesc(fn ($f) => $words->filter(fn ($w) => str_contains(mb_strtolower($f->question.' '.$f->answer), $w))->count())
            ->take(3)
            ->map(fn ($f) => ['question' => $f->question, 'answer' => Str::limit($f->answer, 320)])
            ->values();

        return response()->json(['results' => $results]);
    }

    public function start(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'visitor_type' => ['required', Rule::in(array_keys(SupportChat::VISITOR_TYPES))],
            'message' => ['required', 'string', 'max:1500'],
        ]);

        $chat = SupportChat::create([
            'token' => (string) Str::uuid(),
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'visitor_type' => $data['visitor_type'],
            'user_id' => $request->user()?->id,
            'last_message_at' => now(),
        ]);
        $chat->messages()->create(['sender' => 'visitor', 'body' => $data['message']]);
        Notify::admins('New support chat', "{$chat->name} ({$chat->visitorTypeLabel()}): ".Str::limit($data['message'], 80), route('admin.support.show', $chat));

        return response()->json(['token' => $chat->token, 'messages' => $chat->messages->map->toWidget(), 'status' => $chat->status]);
    }

    public function messages(Request $request, string $token)
    {
        $chat = $this->chat($token);
        $after = (int) $request->query('after', 0);

        return response()->json([
            'status' => $chat->status,
            'messages' => $chat->messages()->where('id', '>', $after)->get()->map->toWidget(),
        ]);
    }

    public function send(Request $request, string $token)
    {
        $chat = $this->chat($token);
        $data = $request->validate(['message' => ['required', 'string', 'max:1500']]);

        if ($chat->status === 'closed') {
            $chat->update(['status' => 'open']); // a new message re-opens the conversation
        }
        $message = $chat->messages()->create(['sender' => 'visitor', 'body' => $data['message']]);
        $chat->update(['last_message_at' => now()]);

        return response()->json(['message' => $message->toWidget(), 'status' => $chat->status]);
    }

    protected function chat(string $token): SupportChat
    {
        abort_unless(Str::isUuid($token), 404);

        return SupportChat::where('token', $token)->firstOrFail();
    }
}
