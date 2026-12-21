<?php

namespace App\Http\Controllers\Institute;

use App\Models\Invitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $institute = $this->institute();
        $replies = $institute->replies()->get()->keyBy('invitation_id');

        $rows = $institute->recipients()->with('invitation.game')
            ->whereHas('invitation', fn ($q) => $q->published()->when($request->game_id, fn ($g, $v) => $g->where('game_id', $v)))
            ->get()
            ->map(fn ($r) => ['recipient' => $r, 'reply' => $replies->get($r->invitation_id), 'status' => $r->trackingStatus($replies->get($r->invitation_id))])
            ->when($request->status, fn ($c, $s) => $c->where('status', $s))
            ->sortByDesc(fn ($row) => $row['recipient']->invitation->published_at)->values();

        return view('institute.invitations.index', [
            'rows' => $rows,
            'games' => \App\Models\Game::whereIn('id', $institute->recipients()->join('invitations', 'invitations.id', '=', 'invitation_recipients.invitation_id')->pluck('invitations.game_id'))->get(),
        ]);
    }

    public function show(Invitation $invitation)
    {
        $recipient = $this->recipientFor($invitation);
        if (! $recipient->seen_at) {
            $recipient->update(['seen_at' => now()]);
        }
        $reply = $this->institute()->replies()->where('invitation_id', $invitation->id)->first();

        return view('institute.invitations.show', [
            'invitation' => $invitation->load(['game', 'attachments', 'parent', 'amendments' => fn ($q) => $q->published()]),
            'recipient' => $recipient,
            'reply' => $reply,
            'status' => $recipient->trackingStatus($reply),
            'queries' => $this->institute()->queries()->where('invitation_id', $invitation->id)->latest()->get(),
        ]);
    }
}
