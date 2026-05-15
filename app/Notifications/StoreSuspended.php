<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class StoreSuspended extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('تم تعليق متجرك')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم تعليق متجرك تلقائيًا بسبب فشل عمليات دفع الاشتراك المتكررة.')
            ->line('يرجى تعبئة رصيدك وإعادة تفعيل المتجر.')
            ->action('تعبئة الرصيد', url('/seller/wallet'))
            ->line('شكرًا لاستخدامك منصتنا.');
    }
}
