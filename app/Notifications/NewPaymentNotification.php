<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NewPaymentNotification extends Notification
{
    use Queueable;

    public $payment;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // أو ['database'] فقط إن لم تستخدم البريد
    }
    public function toBroadcast($notifiable)
{
    return new BroadcastMessage([
        'title' => 'طلب جديد',
        'body' => 'تم استلام طلب جديد من عميل.'
    ]);
}

    public function toDatabase($notifiable)
    {
        return [
            'payment_id' => $this->payment->id,
            'user_name' => $this->payment->user->name,
            'method' => $this->payment->method,
            'reference' => $this->payment->reference,
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('إشعار دفع جديد')
            ->line('تم إرسال عملية دفع جديدة من قبل المستخدم: ' . $this->payment->user->name)
            ->line('طريقة الدفع: ' . $this->payment->method)
            ->line('رقم المرجع: ' . $this->payment->reference)
            ->action('عرض الدفع', url('/admin/payments'))
            ->line('يرجى التحقق والموافقة عليه.');
    }

}
