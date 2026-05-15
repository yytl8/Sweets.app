<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Order;
use App\Models\OrderItem;

class NewOrderForSeller extends Notification implements ShouldQueue
{
    use Queueable;

    public $order;
    public $items;

    public function __construct(Order $order, $items)
    {
        $this->order = $order;
        $this->items = $items;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('طلب جديد يحتوي على منتجاتك')
            ->greeting('مرحبًا،')
            ->line('تم إنشاء طلب جديد يحتوي على منتجات تخصك.');

        foreach ($this->items as $item) {
            $productName = $item->product ? $item->product->name : 'منتج محذوف';
            $mail->line("- {$productName} × {$item->quantity}");
        }

        $mail->action('عرض الطلب', url('/seller/orders/' . $this->order->id))
            ->line('شكرًا لاستخدامك منصتنا!');

        return $mail;
    }
}
