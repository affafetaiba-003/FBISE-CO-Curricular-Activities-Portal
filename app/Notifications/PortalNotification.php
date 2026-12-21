<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PortalNotification extends Notification
{
    public function __construct(
        public string $title,
        public string $message,
        public ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        return config('portal.mail_notifications') && filled($notifiable->email)
            ? ['database', 'mail']
            : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->title.' — FBISE Sports Portal')
            ->greeting('Assalam-o-Alaikum,')
            ->line($this->message);

        if ($this->url) {
            $mail->action('Open in Portal', $this->url);
        }

        return $mail->line('This is an automated message from the FBISE Sports Management Portal.');
    }

    public function toArray(object $notifiable): array
    {
        return ['title' => $this->title, 'message' => $this->message, 'url' => $this->url];
    }
}
