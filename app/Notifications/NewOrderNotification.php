<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // بريد + تخزين في قاعدة البيانات
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('طلب جديد من الموقع')
            ->greeting('مرحبًا!')
            ->line('تم تقديم طلب جديد من قبل المستخدم: ' . $this->order->user->name)
            ->line('إجمالي الطلب: ' . number_format($this->order->total_price, 2) . ' ريال')
            ->action('عرض الطلب', url('/admin/orders/' . $this->order->id))
            ->line('شكرًا لاستخدامك منصتنا!');
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'total_price' => $this->order->total_price,
            'user_name' => $this->order->user->name,
        ];
    }
}
