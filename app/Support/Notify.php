<?php

namespace App\Support;

use App\Models\Institute;
use App\Models\User;
use App\Notifications\PortalNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class Notify
{
    public static function admins(string $title, string $message, ?string $url = null): void
    {
        $admins = User::admins()->where('is_active', true)->get();
        self::send($admins, $title, $message, $url);
    }

    public static function institute(Institute $institute, string $title, string $message, ?string $url = null): void
    {
        if ($institute->user) {
            self::send(collect([$institute->user]), $title, $message, $url);
        }
    }

    public static function user(User $user, string $title, string $message, ?string $url = null): void
    {
        self::send(collect([$user]), $title, $message, $url);
    }

    protected static function send($users, string $title, string $message, ?string $url): void
    {
        if ($users->isEmpty()) {
            return;
        }
        try {
            Notification::send($users, new PortalNotification($title, $message, $url));
        } catch (\Throwable $e) {
            // Never let a mail problem break the main action; the error is logged for IT staff.
            Log::error('Notification failed: '.$e->getMessage());
        }
    }
}
