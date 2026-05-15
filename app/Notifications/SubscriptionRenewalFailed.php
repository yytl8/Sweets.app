<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class SubscriptionRenewalFailed extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('فشل تجديد الاشتراك')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('فشلت عملية تجديد اشتراك متجرك بسبب عدم كفاية الرصيد في المحفظة.')
            ->action('تعبئة الرصيد الآن', url('/seller/wallet'))
            ->line('شكراً لتفهمك.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'فشل تجديد الاشتراك',
            'message' => 'فشلت عملية تجديد اشتراك متجرك بسبب عدم كفاية الرصيد.',
            'action_url' => url('/seller/wallet'),
        ];
    }
}
