<?php

namespace App\Http\Controllers\Institute;

use App\Models\Invitation;
use App\Models\Reply;
use App\Services\NominationValidator;
use App\Services\PdfService;
use App\Support\Audit;
use App\Support\Notify;
use App\Support\Reference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReplyController extends Controller
{
    /** Show the reply form (or the read-only submitted reply). */
    public function show(Invitation $invitation, NominationValidator $validator)
    {
        $recipient = $this->recipientFor($invitation);
        $institute = $this->institute();
        $reply = $institute->replies()->where('invitation_id', $invitation->id)->with(['players', 'documents'])->first();
        $editable = $reply ? $reply->isEditableByInstitute() : ! $recipient->isPastDeadline();

        $players = $institute->players()->where('is_active', true)->orderBy('name')->get();
        $cutoff = $invitation->eligibilityCutoff();
        $game = $invitation->game;

        // Pre-check each player so the form can show who is eligible.
        $players->each(function ($p) use ($game, $cutoff) {
            $p->age_on_cutoff = $p->ageOn($cutoff);
            $p->eligible = (! $game->max_age || $p->age_on_cutoff <= $game->max_age)
                && in_array($p->gender, $game->allowedPlayerGenders(), true)
                && in_array((string) $p->class, $game->allowedClasses(), true);
        });

        return view('institute.replies.form', [
            'invitation' => $invitation->load('game'),
            'recipient' => $recipient,
            'reply' => $reply,
            'editable' => $editable,
            'institute' => $institute,
            'players' => $players,
            'teams' => $institute->teams()->where('game_id', $game->id)->with('players')->get(),
            'cutoff' => $cutoff,
            'profileComplete' => $institute->isProfileComplete(),
        ]);
    }

    public function save(Request $request, Invitation $invitation, NominationValidator $validator)
    {
        $recipient = $this->recipientFor($invitation);
        $institute = $this->institute();
        $reply = $institute->replies()->where('invitation_id', $invitation->id)->first();

        if ($reply ? ! $reply->isEditableByInstitute() : $recipient->isPastDeadline()) {
            return back()->withErrors(['reply' => 'This reply is locked. The deadline has passed or FBISE has already reviewed it.']);
        }

        $submit = $request->input('action') === 'submit';
        $isNomination = $invitation->reply_type === 'nomination';

        $data = $request->validate([
            'participating' => [$isNomination ? 'nullable' : ($submit ? 'required' : 'nullable'), 'in:0,1'],
            'non_participation_reason' => ['nullable', 'string', 'max:2000'],
            'coach_name' => ['nullable', 'string', 'max:120'],
            'coach_phone' => ['nullable', 'string', 'max:30'],
            'manager_name' => ['nullable', 'string', 'max:120'],
            'manager_phone' => ['nullable', 'string', 'max:30'],
            'player_ids' => ['array'],
            'player_ids.*' => ['integer'],
            'documents' => ['array', 'max:5'],
            'documents.*' => ['file', 'mimes:'.config('portal.uploads.document_mimes'), 'max:'.config('portal.uploads.document_max_kb')],
        ], ['participating.required' => 'Please choose whether your institute will participate.']);

        $playerIds = collect($data['player_ids'] ?? [])->map(fn ($id) => (int) $id);
        // Only the institute's own players can be attached.
        $players = $institute->players()->whereIn('id', $playerIds->unique())->get()
            ->sortBy(fn ($p) => $playerIds->search($p->id))->values();

        if ($submit) {
            $errors = [];
            if (! $institute->isProfileComplete()) {
                $errors[] = 'Complete your institute profile before submitting an official reply.';
            }
            if ($isNomination) {
                if ($playerIds->count() !== $playerIds->unique()->count()) {
                    $errors[] = 'The same player has been selected more than once.';
                }
                $errors = array_merge($errors, $validator->validate($invitation, $players, $institute->id));
                if (blank($data['coach_name'] ?? null) && $invitation->game->category === 'team') {
                    $errors[] = 'Coach name is required for team events.';
                }
            } elseif (($data['participating'] ?? null) === '0' && blank($data['non_participation_reason'] ?? null)) {
                $errors[] = 'Please give a reason for not participating.';
            }
            if ($errors) {
                $this->persist($request, $invitation, $reply, $data, $players, 'keep');
                throw ValidationException::withMessages(['nomination' => $errors]);
            }
        }

        $reply = $this->persist($request, $invitation, $reply, $data, $players, $submit ? 'submit' : 'draft');

        if ($submit) {
            Audit::log('reply_submitted', "{$institute->name} submitted {$reply->acknowledgement_no} for {$invitation->reference_no}", $reply);
            Notify::admins('Reply submitted: '.$invitation->reference_no,
                "{$institute->name} submitted a {$invitation->replyTypeLabel()} for {$invitation->game->name}.",
                route('admin.replies.show', $reply));

            return redirect()->route('institute.replies.show', $invitation)
                ->with('success', "Reply submitted successfully. Acknowledgement No: {$reply->acknowledgement_no}. You can download your receipt below.");
        }

        return redirect()->route('institute.replies.show', $invitation)->with('success', 'Draft saved. You can continue editing before the deadline.');
    }

    protected function persist(Request $request, Invitation $invitation, ?Reply $reply, array $data, $players, string $mode): Reply
    {
        return DB::transaction(function () use ($request, $invitation, $reply, $data, $players, $mode) {
            $fields = [
                'participating' => $invitation->reply_type === 'participation' && isset($data['participating']) ? (bool) $data['participating'] : ($invitation->reply_type === 'nomination' ? true : null),
                'non_participation_reason' => $data['non_participation_reason'] ?? null,
                'coach_name' => $data['coach_name'] ?? null,
                'coach_phone' => $data['coach_phone'] ?? null,
                'manager_name' => $data['manager_name'] ?? null,
                'manager_phone' => $data['manager_phone'] ?? null,
            ];

            $reply ??= new Reply([
                'invitation_id' => $invitation->id,
                'institute_id' => $this->institute()->id,
                'type' => $invitation->reply_type,
                'status' => 'draft',
            ]);
            $reply->fill($fields);

            if ($mode === 'submit') {
                $reply->status = 'submitted';
                $reply->submitted_at = now();
                $reply->acknowledgement_no ??= Reference::acknowledgement();
            }
            $reply->save();

            if ($invitation->reply_type === 'nomination') {
                $reply->players()->sync($players->pluck('id')->all());
            }
            foreach ($request->file('documents', []) as $file) {
                $reply->documents()->create([
                    'path' => $file->store('replies/'.$reply->id, 'local'),
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }

            return $reply;
        });
    }

    public function acknowledgement(Invitation $invitation, PdfService $pdf)
    {
        $this->recipientFor($invitation);
        $reply = $this->institute()->replies()->where('invitation_id', $invitation->id)
            ->whereNotNull('acknowledgement_no')->firstOrFail();

        return $pdf->download('pdf.acknowledgement', ['reply' => $reply->load(['institute', 'invitation.game', 'players'])],
            $reply->acknowledgement_no.'.pdf');
    }

    public function history()
    {
        return view('institute.replies.history', [
            'replies' => $this->institute()->replies()->with('invitation.game')->latest('updated_at')->paginate(20),
        ]);
    }

    public function selections()
    {
        return view('institute.selections', [
            'replies' => $this->institute()->replies()->where('status', 'selected')->with(['invitation.game', 'players'])->latest('selected_at')->get(),
        ]);
    }

    public function selectionLetter(int $reply, PdfService $pdf)
    {
        $model = $this->institute()->replies()->where('status', 'selected')->findOrFail($reply);

        return $pdf->download('pdf.selection-letter', ['reply' => $model->load(['institute', 'invitation.game', 'players'])],
            'selection-letter-'.$model->id.'.pdf');
    }
}
