<?php

declare(strict_types=1);

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendUserWelcomeNotification extends Notification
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
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Добро пожаловать на информационный паломнический портал Русской Православной Церкви (Далее Портал)!')
            ->line('Уважаемый(ая), '.$notifiable->name)
            ->line('Благодарим Вас за регистрацию на Информационном паломническом портале Русской Православной Церкви!')
            ->line('Теперь у Вас есть доступ ко множеству возможностей:')
            ->line(' - Личный кабинет паломнической службы (центра)')
            ->line(' - Конструктор туров и поездок')
            ->line(' - Витрина туров')
            ->line(' - Справочники объектов')
            ->line(' - Модуль обработки заявок')
            ->line(' - Поиск и бронирование туров')
            ->line('Для начала работы на Портале, пожалуйста, заполните информацию в профиле Паломнической службы (центра).')
            ->line('Воспользуйтесь инструкцией по работе с модулями личного кабинета.')
            ->line('Если у Вас возникнут вопросы, наша служба поддержки готова на них ответить.')
            ->line('Вопросы и предложения можно направить на адрес электронной почты support@palomnik-online.ru');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
