<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Institute;
use App\Models\Invitation;
use App\Models\InvitationRecipient;
use App\Services\InvitationPublisher;
use App\Services\PdfService;
use App\Services\RecipientResolver;
use App\Support\Audit;
use App\Support\Notify;
use App\Support\Reference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    public function __construct(protected RecipientResolver $resolver, protected InvitationPublisher $publisher) {}

    public function index(Request $request)
    {
        $invitations = Invitation::with('game')->withCount('recipients')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('subject', 'like', "%{$v}%")->orWhere('reference_no', 'like', "%{$v}%")))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->game_id, fn ($q, $v) => $q->where('game_id', $v))
            ->latest()->paginate(20)->withQueryString();

        $invitations->getCollection()->each(function ($inv) {
            $inv->submitted_count = $inv->replies()->where('status', '!=', 'draft')->count();
        });

        return view('admin.invitations.index', ['invitations' => $invitations, 'games' => Game::orderBy('name')->get()]);
    }

    public function create(Request $request)
    {
        $parent = $request->filled('amend') ? Invitation::published()->findOrFail($request->amend) : null;
        // "Create invitation" from a game page: start with that game and its nomination deadline
        $fromGame = ! $parent && $request->filled('game') ? Game::find($request->integer('game')) : null;
        $gameDeadline = $fromGame?->nominationsOpen() ? $fromGame->nomination_deadline : null;

        $invitation = new Invitation([
            'game_id' => $parent?->game_id ?? $fromGame?->id,
            'reply_type' => $parent?->reply_type ?? 'nomination',
            'subject' => $parent ? 'Amendment: '.$parent->subject : null,
            'body' => $parent?->body,
            'deadline_at' => $parent?->deadline_at ?? $gameDeadline,
            'eligibility_cutoff_date' => $parent?->eligibility_cutoff_date,
            'recipient_criteria' => $parent?->recipient_criteria ?? ['mode' => 'all'],
        ]);

        return view('admin.invitations.form', $this->formData($invitation) + ['parent' => $parent]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $parent = $request->filled('parent_id') ? Invitation::published()->findOrFail($request->parent_id) : null;

        $invitation = DB::transaction(function () use ($request, $data, $parent) {
            $invitation = Invitation::create($data + [
                'reference_no' => Reference::invitation(),
                'parent_id' => $parent?->id,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            $this->storeFiles($request, $invitation);

            return $invitation;
        });

        Audit::log('invitation_created', "Created {$invitation->reference_no}", $invitation);

        return $this->afterSave($request, $invitation);
    }

    public function show(Invitation $invitation)
    {
        $invitation->load(['game', 'attachments', 'parent', 'amendments', 'creator']);

        return view('admin.invitations.show', [
            'invitation' => $invitation,
            'counts' => $this->trackingCounts($invitation),
            'recipientCount' => $invitation->isPublished() ? $invitation->recipients()->count() : $this->resolver->count($invitation->recipient_criteria ?? []),
        ]);
    }

    public function edit(Invitation $invitation)
    {
        abort_if($invitation->isPublished(), 403, 'Published invitations cannot be edited. Issue an amendment instead.');

        return view('admin.invitations.form', $this->formData($invitation) + ['parent' => $invitation->parent]);
    }

    public function update(Request $request, Invitation $invitation)
    {
        abort_if($invitation->isPublished(), 403, 'Published invitations cannot be edited. Issue an amendment instead.');
        $invitation->update($this->validated($request));
        $this->storeFiles($request, $invitation);
        Audit::log('invitation_updated', "Updated draft {$invitation->reference_no}", $invitation);

        return $this->afterSave($request, $invitation);
    }

    public function destroy(Invitation $invitation)
    {
        abort_if($invitation->isPublished(), 403, 'Published invitations cannot be deleted.');
        Audit::log('invitation_deleted', "Deleted draft {$invitation->reference_no}", $invitation);
        $invitation->delete();

        return redirect()->route('admin.invitations.index')->with('success', 'Draft deleted.');
    }

    public function publish(Invitation $invitation)
    {
        abort_if($invitation->isPublished(), 422, 'Already published.');
        $count = $this->publisher->publish($invitation);

        return redirect()->route('admin.invitations.show', $invitation)
            ->with('success', "Invitation published to {$count} institute(s).");
    }

    public function extend(Request $request, Invitation $invitation)
    {
        abort_unless($invitation->isPublished(), 422);
        $data = $request->validate([
            'deadline_at' => ['required', 'date', 'after:'.$invitation->deadline_at->toDateTimeString()],
            'institute_id' => ['nullable', 'integer'],
        ], ['deadline_at.after' => 'The new deadline must be later than the current deadline.']);

        if (! empty($data['institute_id'])) {
            $recipient = $invitation->recipients()->where('institute_id', $data['institute_id'])->with('institute')->firstOrFail();
            $recipient->update(['deadline_override' => $data['deadline_at']]);
            $targets = collect([$recipient->institute]);
            $msg = "Extended deadline for {$recipient->institute->name}";
        } else {
            $old = $invitation->deadline_at->format('d M Y h:i A');
            $invitation->update(['deadline_at' => $data['deadline_at'], 'reminder_sent_at' => null, 'deadline_notified_at' => null]);
            $targets = $invitation->recipients()->with('institute.user')->get()->pluck('institute');
            $msg = "Extended deadline for all recipients (was {$old})";
        }

        $new = \Illuminate\Support\Carbon::parse($data['deadline_at'])->format('d M Y, h:i A');
        foreach ($targets as $institute) {
            Notify::institute($institute, 'Deadline extended: '.$invitation->reference_no,
                "The reply deadline for {$invitation->game->name} is now {$new}.", route('institute.invitations.show', $invitation));
        }
        Audit::log('deadline_extended', $msg.' → '.$new, $invitation);

        return back()->with('success', 'Deadline extended and institutes notified.');
    }

    public function tracking(Request $request, Invitation $invitation)
    {
        abort_unless($invitation->isPublished(), 404);
        $recipients = $invitation->recipients()->with('institute')->get();
        $replies = $invitation->replies()->get()->keyBy('institute_id');

        $rows = $recipients->map(fn (InvitationRecipient $r) => [
            'recipient' => $r,
            'reply' => $replies->get($r->institute_id),
            'status' => $r->trackingStatus($replies->get($r->institute_id)),
        ])
            ->when($request->status, fn ($c, $s) => $c->where('status', $s))
            ->when($request->region, fn ($c, $v) => $c->filter(fn ($row) => $row['recipient']->institute->region === $v))
            ->sortBy(fn ($row) => $row['recipient']->institute->name)->values();

        return view('admin.invitations.tracking', [
            'invitation' => $invitation->load('game'),
            'rows' => $rows,
            'counts' => $this->trackingCounts($invitation),
        ]);
    }

    public function remind(Request $request, Invitation $invitation)
    {
        abort_unless($invitation->isPublished(), 404);
        $sent = 0;
        foreach ($invitation->recipients()->with('institute.user')->get() as $recipient) {
            if (in_array($recipient->trackingStatus(), ['not_seen', 'seen', 'draft'], true)) {
                Notify::institute($recipient->institute, 'Reminder: '.$invitation->reference_no,
                    "Please submit your reply for {$invitation->game->name} before {$recipient->effectiveDeadline()->format('d M Y, h:i A')}.",
                    route('institute.invitations.show', $invitation));
                $recipient->update(['reminded_at' => now()]);
                $sent++;
            }
        }
        Audit::log('reminder_sent', "Sent reminders for {$invitation->reference_no} to {$sent} institute(s)", $invitation);

        return back()->with('success', "Reminder sent to {$sent} institute(s) that have not submitted.");
    }

    public function pdf(Invitation $invitation, PdfService $pdf)
    {
        return $pdf->download('pdf.invitation', ['invitation' => $invitation->load('game')],
            str_replace('/', '-', $invitation->reference_no).'.pdf');
    }

    /** AJAX: how many institutes match the chosen recipient criteria. */
    public function recipientCount(Request $request)
    {
        return response()->json(['count' => $this->resolver->count($this->criteriaFrom($request))]);
    }

    protected function afterSave(Request $request, Invitation $invitation)
    {
        $action = $request->input('action', 'draft');

        if ($action === 'publish') {
            $count = $this->publisher->publish($invitation);

            return redirect()->route('admin.invitations.show', $invitation)->with('success', "Invitation published to {$count} institute(s).");
        }
        if ($action === 'schedule' && $invitation->publish_at) {
            $invitation->update(['status' => 'scheduled']);

            return redirect()->route('admin.invitations.show', $invitation)
                ->with('success', 'Invitation scheduled for '.$invitation->publish_at->format('d M Y, h:i A').'.');
        }
        $invitation->update(['status' => 'draft']);

        return redirect()->route('admin.invitations.show', $invitation)->with('success', 'Saved as draft.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'game_id' => ['required', Rule::exists('games', 'id')->whereNull('deleted_at')],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:20000'],
            'reply_type' => ['required', Rule::in(array_keys(config('portal.reply_types')))],
            'deadline_at' => ['required', 'date', 'after:now'],
            'publish_at' => ['nullable', 'date', 'after:now', 'required_if:action,schedule'],
            'eligibility_cutoff_date' => ['nullable', 'date'],
            'recipient_mode' => ['required', Rule::in(['all', 'filtered', 'selected'])],
            'regions' => ['array'], 'regions.*' => [Rule::in(config('portal.regions'))],
            'types' => ['array'], 'types.*' => [Rule::in(array_keys(config('portal.institute_types')))],
            'categories' => ['array'], 'categories.*' => [Rule::in(array_keys(config('portal.institute_categories')))],
            'institute_ids' => ['array', 'required_if:recipient_mode,selected'], 'institute_ids.*' => ['integer'],
            'letter' => ['nullable', 'file', 'mimes:pdf', 'max:'.config('portal.uploads.document_max_kb')],
            'attachments' => ['array', 'max:5'],
            'attachments.*' => ['file', 'mimes:'.config('portal.uploads.document_mimes'), 'max:'.config('portal.uploads.document_max_kb')],
        ], ['institute_ids.required_if' => 'Select at least one institute.']);

        $criteria = $this->criteriaFrom($request);
        if ($this->resolver->count($criteria) === 0 && $request->input('action') === 'publish') {
            throw \Illuminate\Validation\ValidationException::withMessages(['recipient_mode' => 'No active institutes match the selected recipients.']);
        }

        return collect($data)->only(['game_id', 'subject', 'body', 'reply_type', 'deadline_at', 'publish_at', 'eligibility_cutoff_date'])
            ->all() + ['recipient_criteria' => $criteria];
    }

    protected function criteriaFrom(Request $request): array
    {
        return [
            'mode' => $request->input('recipient_mode', 'all'),
            'regions' => array_values((array) $request->input('regions', [])),
            'types' => array_values((array) $request->input('types', [])),
            'categories' => array_values((array) $request->input('categories', [])),
            'institute_ids' => array_map('intval', (array) $request->input('institute_ids', [])),
        ];
    }

    protected function storeFiles(Request $request, Invitation $invitation): void
    {
        if ($request->hasFile('letter')) {
            $file = $request->file('letter');
            $invitation->update([
                'letter_path' => $file->store('invitations/letters', 'local'),
                'letter_name' => $file->getClientOriginalName(),
            ]);
        }
        foreach ($request->file('attachments', []) as $file) {
            $invitation->attachments()->create([
                'path' => $file->store('invitations/attachments', 'local'),
                'original_name' => $file->getClientOriginalName(),
            ]);
        }
    }

    protected function formData(Invitation $invitation): array
    {
        return [
            'invitation' => $invitation,
            'games' => Game::active()->orderBy('name')->get(),
            'institutes' => Institute::active()->orderBy('name')->get(['id', 'name', 'region', 'type', 'category']),
        ];
    }

    protected function trackingCounts(Invitation $invitation): array
    {
        $replies = $invitation->replies()->get()->keyBy('institute_id');
        $statuses = $invitation->recipients()->with('invitation')->get()
            ->map(fn ($r) => $r->trackingStatus($replies->get($r->institute_id)));

        return [
            'total' => $statuses->count(),
            'not_seen' => $statuses->filter(fn ($s) => $s === 'not_seen')->count(),
            'seen' => $statuses->filter(fn ($s) => $s === 'seen')->count(),
            'draft' => $statuses->filter(fn ($s) => $s === 'draft')->count(),
            'submitted' => $statuses->filter(fn ($s) => in_array($s, ['submitted', 'approved', 'rejected', 'returned', 'selected'], true))->count(),
            'overdue' => $statuses->filter(fn ($s) => $s === 'overdue')->count(),
        ];
    }
}
