<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Invitation;
use App\Models\Reply;
use App\Services\NominationValidator;
use App\Services\PdfService;
use App\Services\SpreadsheetService;
use App\Support\Audit;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReplyController extends Controller
{
    public function index(Request $request)
    {
        $replies = Reply::with(['institute', 'invitation.game'])
            ->where('status', '!=', 'draft')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->invitation_id, fn ($q, $v) => $q->where('invitation_id', $v))
            ->when($request->game_id, fn ($q, $v) => $q->whereHas('invitation', fn ($i) => $i->where('game_id', $v)))
            ->when($request->q, fn ($q, $v) => $q->whereHas('institute', fn ($i) => $i->where('name', 'like', "%{$v}%")))
            ->latest('submitted_at')->paginate(25)->withQueryString();

        return view('admin.replies.index', [
            'replies' => $replies,
            'games' => Game::orderBy('name')->get(),
            'invitations' => Invitation::published()->latest()->get(['id', 'reference_no']),
        ]);
    }

    public function show(Reply $reply, NominationValidator $validator)
    {
        abort_if($reply->status === 'draft', 404);
        $reply->load(['institute', 'invitation.game', 'players', 'documents', 'reviewer']);

        return view('admin.replies.show', [
            'reply' => $reply,
            'eligibilityIssues' => $reply->type === 'nomination'
                ? $validator->validate($reply->invitation, $reply->players, $reply->institute_id)
                : [],
            'cutoff' => $reply->invitation->eligibilityCutoff(),
        ]);
    }

    public function review(Request $request, Reply $reply)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject,return'],
            'admin_remarks' => ['nullable', 'string', 'max:2000', 'required_if:decision,return', 'required_if:decision,reject'],
        ], ['admin_remarks.required_if' => 'Please write remarks explaining the decision.']);

        abort_unless(in_array($reply->status, ['submitted', 'approved', 'rejected'], true), 422, 'This reply cannot be reviewed in its current status.');

        $status = ['approve' => 'approved', 'reject' => 'rejected', 'return' => 'returned'][$data['decision']];
        $reply->update([
            'status' => $status,
            'admin_remarks' => $data['admin_remarks'] ?? null,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        $label = $reply->statusLabel();
        Audit::log('reply_'.$status, "{$label}: {$reply->institute->name} for {$reply->invitation->reference_no}", $reply, $data);
        Notify::institute($reply->institute, "Reply {$label}: {$reply->invitation->reference_no}",
            "Your reply for {$reply->invitation->game->name} has been marked \"{$label}\"."
                .($reply->admin_remarks ? " Remarks: {$reply->admin_remarks}" : ''),
            route('institute.replies.show', $reply->invitation));

        return back()->with('success', "Reply marked as {$label}.");
    }

    /** Explicit selection decision — approval alone never selects a team. */
    public function select(Request $request, Reply $reply)
    {
        abort_unless(in_array($reply->status, ['approved', 'selected'], true), 422, 'Only approved replies can be selected.');
        $data = $request->validate(['player_ids' => ['array'], 'player_ids.*' => ['integer']]);

        DB::transaction(function () use ($reply, $data) {
            if ($reply->type === 'nomination') {
                $chosen = collect($data['player_ids'] ?? []);
                foreach ($reply->players as $player) {
                    $reply->players()->updateExistingPivot($player->id, ['is_selected' => $chosen->contains($player->id)]);
                }
            }
            $reply->update(['status' => 'selected', 'selected_at' => now()]);
        });

        Audit::log('team_selected', "Selected {$reply->institute->name} for {$reply->invitation->game->name}", $reply, $data);
        Notify::institute($reply->institute, 'Selected: '.$reply->invitation->game->name,
            "Congratulations. Your institute has been selected for {$reply->invitation->game->name}. Your selection letter is available in the portal.",
            route('institute.selections.index'));

        return back()->with('success', 'Selection saved and the institute has been notified.');
    }

    public function unselect(Reply $reply)
    {
        abort_unless($reply->status === 'selected', 422);
        $reply->update(['status' => 'approved', 'selected_at' => null]);
        $reply->players()->newPivotStatement()->where('reply_id', $reply->id)->update(['is_selected' => false]);
        Audit::log('team_unselected', "Selection withdrawn for {$reply->institute->name}", $reply);

        return back()->with('success', 'Selection withdrawn.');
    }

    public function selections(Invitation $invitation)
    {
        return view('admin.replies.selections', [
            'invitation' => $invitation->load('game'),
            'replies' => $invitation->replies()->where('status', 'selected')->with(['institute', 'players'])->get(),
        ]);
    }

    public function selectionsExport(Request $request, Invitation $invitation, PdfService $pdf, SpreadsheetService $sheets)
    {
        $replies = $invitation->replies()->where('status', 'selected')->with(['institute', 'players'])->get();
        $filename = 'selection-'.str_replace('/', '-', $invitation->reference_no);

        if ($request->format === 'xlsx') {
            $rows = [];
            foreach ($replies as $r) {
                $selected = $r->players->where('pivot.is_selected', true);
                if ($selected->isEmpty()) {
                    $rows[] = [$r->institute->name, $r->institute->region, '—', '', '', ''];
                }
                foreach ($selected as $p) {
                    $rows[] = [$r->institute->name, $r->institute->region, $p->name, $p->father_name, $p->class, $p->registration_no];
                }
            }

            return $sheets->download($filename.'.xlsx', ['Institute', 'Region', 'Player', 'Father Name', 'Class', 'Registration No'], $rows, 'Selection');
        }

        return $pdf->download('pdf.selection-list', ['invitation' => $invitation->load('game'), 'replies' => $replies], $filename.'.pdf');
    }

    public function letter(Reply $reply, PdfService $pdf)
    {
        abort_unless($reply->status === 'selected', 404);

        return $pdf->download('pdf.selection-letter', ['reply' => $reply->load(['institute', 'invitation.game', 'players'])],
            'selection-letter-'.$reply->id.'.pdf');
    }
}
