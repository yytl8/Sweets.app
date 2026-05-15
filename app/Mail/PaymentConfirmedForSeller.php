<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class PaymentConfirmedForSeller extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject('تم تأكيد الدفع لطلب يحتوي منتجاتك')
            ->view('emails.payment_confirmed_seller')
            ->with([
                'order' => $this->order,
            ]);
    }
}
