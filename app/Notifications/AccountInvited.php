<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountInvited extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly string $plainToken)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('invitation.show', $this->plainToken);

        return (new MailMessage)
            ->subject(trans('invitations.mail_subject', ['app' => config('app.name')]))
            ->greeting(trans('invitations.mail_greeting', ['name' => $notifiable->name]))
            ->line(trans('invitations.mail_body', ['app' => config('app.name')]))
            ->action(trans('invitations.mail_cta'), $url)
            ->line(trans('invitations.mail_expiry'));
    }
}
