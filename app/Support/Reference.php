<?php

namespace App\Support;

use App\Models\Invitation;
use App\Models\Reply;

class Reference
{
    /** e.g. FBISE/SPORTS/2026/0007 */
    public static function invitation(): string
    {
        $year = now()->year;
        $prefix = "FBISE/SPORTS/{$year}/";
        $last = Invitation::withTrashed()->where('reference_no', 'like', $prefix.'%')
            ->orderByDesc('reference_no')->value('reference_no');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /** e.g. ACK-2026-000123 */
    public static function acknowledgement(): string
    {
        $year = now()->year;
        $prefix = "ACK-{$year}-";
        $last = Reply::where('acknowledgement_no', 'like', $prefix.'%')
            ->orderByDesc('acknowledgement_no')->value('acknowledgement_no');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}
