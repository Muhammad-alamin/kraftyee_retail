<?php

namespace App\Mail;

use App\Model\Product;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorProductApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;
    public $product;

    public function __construct(User $vendor, Product $product)
    {
        $this->vendor = $vendor;
        $this->product = $product;
    }

    public function build()
    {
        return $this->subject('Vendor Product Approval Request')
            ->view('emails.vendor_product_approval_request')
            ->with([
                'vendorName' => $this->vendor->name,
                'productName' => $this->product->product_name,
                'productId' => $this->product->id,
            ]);
    }
}
