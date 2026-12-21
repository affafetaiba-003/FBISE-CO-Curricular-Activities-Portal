@php
    $map = [
        'not_seen' => ['Not Seen', 'secondary'],
        'seen' => ['Seen', 'info'],
        'draft' => ['Draft', 'warning'],
        'submitted' => ['Submitted', 'primary'],
        'overdue' => ['Overdue', 'danger'],
        'returned' => ['Returned for Correction', 'warning'],
        'approved' => ['Approved', 'success'],
        'rejected' => ['Rejected', 'danger'],
        'selected' => ['Selected', 'success'],
        'pending' => ['Pending Verification', 'warning'],
        'published' => ['Published', 'success'],
        'scheduled' => ['Scheduled', 'info'],
        'open' => ['Open', 'warning'],
        'answered' => ['Answered', 'success'],
        'closed' => ['Closed', 'secondary'],
        'active' => ['Active', 'success'],
        'inactive' => ['Inactive', 'secondary'],
    ];
    [$label, $color] = $map[$status] ?? [ucwords(str_replace('_', ' ', $status)), 'secondary'];
    $textClass = in_array($color, ['warning', 'info']) ? 'text-dark' : '';
@endphp
<span class="badge text-bg-{{ $color }} {{ $textClass }}">{{ $label }}</span>
