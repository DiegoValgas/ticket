<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $token)
    {
    }

    /**
     * Channels that notification must be sent.
     *
     * @param object $notifiable The user model object.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * The email action.
     *
     * @param object $notifiable The user model object.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = url(
            sprintf(
                '/auth/reset-password/%s?%s',
                $this->token,
                http_build_query(['email' => $notifiable->getEmailForPasswordReset()])
            )
        );

        return (new MailMessage)
            ->subject('Redefinição de senha')
            ->view('emails.auth.password-reset', [
                'user' => $notifiable,
                'url' => $url,
                'expiration' => config(
                    'auth.passwords.' . config('auth.defaults.passwords') . '.expire'
                ),
            ]);
    }
}
