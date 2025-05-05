<?php

namespace App\Mail;

use App\Model\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorOrderNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $vendor;

    public function __construct(Order $order, $vendor)
    {
        $this->order = $order;
        $this->vendor = $vendor;
    }

    public function build()
    {
        return $this->subject('Product Sold Notification')
                    ->view('emails.vendor_order_notification')
                    ->with([
                        'order' => $this->order,
                        'vendor' => $this->vendor,
                    ]);
    }
}

