<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Institute;
use App\Models\InvitationRecipient;
use App\Models\Reply;

/**
 * Builds report tables (headers + rows) straight from the database.
 * Every report can be filtered by game, region and date range.
 */
class ReportBuilder
{
    public const TYPES = [
        'institute_participation' => 'Institute-wise Participation',
        'game_participation' => 'Game-wise Participation',
        'region' => 'Region-wise Report',
        'gender' => 'Gender-wise Report',
        'pending' => 'Pending Replies',
        'overdue' => 'Overdue Institutes',
        'submitted' => 'Submitted Replies',
        'reviewed' => 'Approved & Rejected Replies',
        'selected' => 'Selected Teams',
        'nominations' => 'Player Nomination List',
    ];

    public function build(string $type, array $filters = []): array
    {
        return match ($type) {
            'institute_participation' => $this->instituteParticipation($filters),
            'game_participation' => $this->gameParticipation($filters),
            'region' => $this->regionReport($filters),
            'gender' => $this->genderReport($filters),
            'pending' => $this->recipientReport($filters, 'pending'),
            'overdue' => $this->recipientReport($filters, 'overdue'),
            'submitted' => $this->replyReport($filters, ['submitted']),
            'reviewed' => $this->replyReport($filters, ['approved', 'rejected']),
            'selected' => $this->replyReport($filters, ['selected']),
            'nominations' => $this->nominations($filters),
            default => ['headers' => [], 'rows' => []],
        };
    }

    protected function replies(array $f)
    {
        return Reply::query()
            ->with(['institute', 'invitation.game'])
            ->where('status', '!=', 'draft')
            ->when($f['game_id'] ?? null, fn ($q, $v) => $q->whereHas('invitation', fn ($i) => $i->where('game_id', $v)))
            ->when($f['region'] ?? null, fn ($q, $v) => $q->whereHas('institute', fn ($i) => $i->where('region', $v)))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('submitted_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('submitted_at', '<=', $v));
    }

    protected function instituteParticipation(array $f): array
    {
        $rows = Institute::approved()
            ->when($f['region'] ?? null, fn ($q, $v) => $q->where('region', $v))
            ->withCount([
                'recipients as invited',
                'replies as submitted' => fn ($q) => $q->where('status', '!=', 'draft'),
                'replies as approved' => fn ($q) => $q->whereIn('status', ['approved', 'selected']),
                'replies as selected' => fn ($q) => $q->where('status', 'selected'),
            ])->orderBy('name')->get()
            ->map(fn ($i) => [$i->name, $i->region, $i->typeLabel(), $i->categoryLabel(), $i->invited, $i->submitted, $i->approved, $i->selected])
            ->all();

        return ['headers' => ['Institute', 'Region', 'Type', 'Category', 'Invitations', 'Replies Submitted', 'Approved', 'Selected'], 'rows' => $rows];
    }

    protected function gameParticipation(array $f): array
    {
        $rows = Game::query()->when($f['game_id'] ?? null, fn ($q, $v) => $q->where('id', $v))->orderBy('name')->get()
            ->map(function (Game $g) use ($f) {
                $base = $this->replies($f)->whereHas('invitation', fn ($q) => $q->where('game_id', $g->id));

                return [
                    $g->name, $g->genderLabel(), $g->levelLabel(),
                    InvitationRecipient::whereHas('invitation', fn ($q) => $q->where('game_id', $g->id))->count(),
                    (clone $base)->count(),
                    (clone $base)->where(fn ($q) => $q->where('participating', true)->orWhere('type', 'nomination'))->count(),
                    (clone $base)->where('status', 'selected')->count(),
                ];
            })->all();

        return ['headers' => ['Game', 'Gender', 'Level', 'Institutes Invited', 'Replies', 'Participating / Nominated', 'Selected'], 'rows' => $rows];
    }

    protected function regionReport(array $f): array
    {
        $rows = collect(config('portal.regions'))->map(function ($region) use ($f) {
            $institutes = Institute::approved()->where('region', $region)->count();
            $replies = $this->replies($f)->whereHas('institute', fn ($q) => $q->where('region', $region));

            return [$region, $institutes, (clone $replies)->count(), (clone $replies)->whereIn('status', ['approved', 'selected'])->count(), (clone $replies)->where('status', 'selected')->count()];
        })->all();

        return ['headers' => ['Region', 'Approved Institutes', 'Replies Submitted', 'Approved', 'Selected'], 'rows' => $rows];
    }

    protected function genderReport(array $f): array
    {
        $rows = collect(config('portal.game_genders'))->map(function ($label, $gender) use ($f) {
            $replies = $this->replies($f)->whereHas('invitation.game', fn ($q) => $q->where('gender', $gender));

            return [$label, Game::where('gender', $gender)->count(), (clone $replies)->count(), (clone $replies)->where('status', 'selected')->count()];
        })->values()->all();

        return ['headers' => ['Gender Category', 'Games', 'Replies Submitted', 'Selected'], 'rows' => $rows];
    }

    protected function recipientReport(array $f, string $mode): array
    {
        $rows = InvitationRecipient::with(['institute', 'invitation.game'])
            ->whereHas('invitation', fn ($q) => $q->published()->when($f['game_id'] ?? null, fn ($g, $v) => $g->where('game_id', $v)))
            ->when($f['region'] ?? null, fn ($q, $v) => $q->whereHas('institute', fn ($i) => $i->where('region', $v)))
            ->get()
            ->filter(function (InvitationRecipient $r) use ($mode) {
                $status = $r->trackingStatus();

                return $mode === 'overdue' ? $status === 'overdue' : in_array($status, ['not_seen', 'seen', 'draft'], true);
            })
            ->map(fn ($r) => [
                $r->institute->name, $r->institute->region, $r->invitation->reference_no, $r->invitation->game->name,
                $r->effectiveDeadline()->format('d M Y h:i A'), ucwords(str_replace('_', ' ', $r->trackingStatus())),
            ])->values()->all();

        return ['headers' => ['Institute', 'Region', 'Invitation', 'Game', 'Deadline', 'Status'], 'rows' => $rows];
    }

    protected function replyReport(array $f, array $statuses): array
    {
        $rows = $this->replies($f)->whereIn('status', $statuses)->latest('submitted_at')->get()
            ->map(fn (Reply $r) => [
                $r->acknowledgement_no, $r->institute->name, $r->institute->region, $r->invitation->reference_no,
                $r->invitation->game->name, $r->invitation->replyTypeLabel(), $r->statusLabel(),
                optional($r->submitted_at)->format('d M Y h:i A'), $r->admin_remarks,
            ])->all();

        return ['headers' => ['Acknowledgement', 'Institute', 'Region', 'Invitation', 'Game', 'Reply Type', 'Status', 'Submitted', 'Remarks'], 'rows' => $rows];
    }

    protected function nominations(array $f): array
    {
        $rows = [];
        $this->replies($f)->where('type', 'nomination')->with('players')->get()->each(function (Reply $r) use (&$rows) {
            foreach ($r->players as $p) {
                $rows[] = [
                    $r->institute->name, $r->invitation->game->name, $p->name, $p->father_name,
                    $p->date_of_birth->format('d M Y'), $p->class, $p->registration_no, $r->statusLabel(),
                    $p->pivot->is_selected ? 'Yes' : 'No',
                ];
            }
        });

        return ['headers' => ['Institute', 'Game', 'Player', 'Father Name', 'Date of Birth', 'Class', 'Registration No', 'Reply Status', 'Selected'], 'rows' => $rows];
    }
}
