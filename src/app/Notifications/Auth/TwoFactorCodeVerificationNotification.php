<?php

declare(strict_types=1);

namespace App\Notifications\Auth;

use App\Models\User;
use App\Services\OneTimePasswordService;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Random\RandomException;

class TwoFactorCodeVerificationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(Authenticatable $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @throws RandomException
     */
    public function toMail(Authenticatable $notifiable): MailMessage
    {
        $otpService = resolve(OneTimePasswordService::class);

        /** @var User $notifiable */
        $otp = $otpService->getOtpCode($notifiable, $notifiable->getIdentityKey());

        return (new MailMessage)
            ->subject('Ваш код верификации')
            ->line("Ваш код: **$otp**")
            ->line('Код действителен 5 минут.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(Authenticatable $notifiable): array
    {
        return [
            //
        ];
    }
}
