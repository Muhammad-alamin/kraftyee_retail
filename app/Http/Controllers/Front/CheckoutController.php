<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Model\BillingAddress;
use App\Model\Brand;
use App\Model\BrandCommission;
use App\Model\Cart;
use App\Model\Category;
use App\Model\DeliveryCharge;
use App\Model\Order;
use App\Model\OrderDetails;
use App\Model\Product;
use App\Model\ShippingAddress;
use App\User;
use App\VendorProfit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;
use App\Mail\VendorOrderNotificationMail;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->all();
        //        echo "<pre>";print_r($data);die;
        $session_id = Session::get('session_id');
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $userInformation = User::findorFail($user_id);
            //            $delivery_charge = $request['delivery_charge'];
            $delivery_charge = DeliveryCharge::all();
            ;
            $user_email = Auth::user()->email;
            $userDetails = User::find($user_id);
            $userCart = DB::table('carts')->where(['session_id' => $session_id])->get();
            $cartItem = Cart::where('session_id', $session_id)->sum('pro_quantity');
            foreach ($userCart as $key => $product) {
                $productDetails = Product::where('id', $product->pro_id)->first();
                $userCart[$key]->image = $productDetails->product_thumbnail_image;
            }
            // return view('wayshop.products.order_review')->with(compact('userDetails','shippingDetails','userCart'));
            return view('front.checkout')->with(compact('userInformation', 'userDetails', 'userCart', 'delivery_charge', 'cartItem'));
        } else {
            return view('front.checkout');
        }
    }

    public function store(Request $request)
    {
        //        $request->validate([
//            'billing_name' => 'required',
//            'billing_email' => 'required',
//            'billing_mobile' => 'required',
//            'billing_address' => 'required',
//            'billing_city' => 'required',
//            'billing_state' => 'required',
//            'billing_zip' => 'required',
//
//            'shipping_name' => 'required',
//            'shipping_mobile' => 'required',
//            'shipping_address' => 'required',
//            'shipping_city' => 'required',
//            'shipping_state' => 'required',
//            'shipping_zip' => 'required',
//        ]);

        $data = $request->all();
        $user_email = Auth::user()->email;
        //        echo "<pre>";print_r($data);die;


        $billingAddress = new BillingAddress();

        $billingAddress->user_id = Auth::user()->id;
        $billingAddress->name = $request->billing_name;
        $billingAddress->email = $request->billing_email;
        $billingAddress->mobile = $request->billing_mobile;
        $billingAddress->address = $request->billing_address;
        $billingAddress->city = $request->billing_city;
        $billingAddress->state = $request->billing_state;
        $billingAddress->zip = $request->billing_zip;
        $billingAddress->save();

        $shippingAddress = new ShippingAddress();
        $shippingAddress->user_id = Auth::user()->id;
        $shippingAddress->shipping_name = $request->shipping_name;
        $shippingAddress->shipping_country = $request->shipping_country;
        $shippingAddress->shipping_mobile = $request->shipping_phone;
        $shippingAddress->shipping_address = $request->shipping_address;
        $shippingAddress->shipping_city = $request->shipping_city;
        $shippingAddress->shipping_state = $request->shipping_state;
        $shippingAddress->shipping_zip = $request->shipping_zip;
        $shippingAddress->shipping_notes = $request->shipping_notes;
        $shippingAddress->save();

        $user_id = Auth::user()->id;
        $user_email = Auth::user()->email;
        $fetchVendorId = Product::where('id', $data['pro_id'])->first();
        $vendor_id = User::where('id', $fetchVendorId->user_id)->first();
        //Get Shipping Details of Users
        $shippingDetails = ShippingAddress::where(['user_id' => $user_id])->first();
        if (empty(Session::get('CouponCode'))) {
            $coupon_code = 'Not Used';
        } else {
            $coupon_code = Session::get('CouponCode');
        }
        if (empty(Session::get('CouponAmount'))) {
            $coupon_amount = '0';
        } else {
            $coupon_amount = Session::get('CouponAmount');
        }

        $main_total = $data['grand_total'];

        // echo "<pre>";print_r($data);
        $order = new Order();
        $order->order_id = 'O-' . time();
        $order->user_id = $user_id;
        // $order->brand_id = $data['brand_id'];
        $order->vendor_id = $vendor_id->id;
        $order->category_id = $data['category_id'];
        $order->invoice_id = time();
        $order->user_email = $user_email;
        $order->full_name = $shippingDetails->shipping_name;
        $order->address = $shippingDetails->shipping_address;
        $order->city = $shippingDetails->shipping_city;
        $order->state = $shippingDetails->shipping_state;
        $order->zip = $shippingDetails->shipping_zip;
        $order->country = $shippingDetails->shipping_country;
        $order->phone = $shippingDetails->shipping_mobile;
        $order->notes = $shippingDetails->shipping_notes;
        $order->coupon_code = $coupon_code;
        $order->coupon_amount = $coupon_amount;
        $order->product_price = $data['product_price'];
        $order->payment_method = 'card';
        $order->grand_total = $main_total;
        $order->delivery_charge = $data['ajax_delivery_charge'];
        $order->order_date = date('d/m/Y');
        $order->order_month = date('F');
        $order->order_year = date('Y');
        if ($request->payment_method != 'card') {
            $order->status = Order::STATUS_PROCESSING;
        }

        $order->Save();

        $session_id = Session::get('session_id');

        $catProducts = Cart::with('product')->where(['session_id' => $session_id])->get();

        foreach ($catProducts as $pro) {
            $cartPro = new OrderDetails();
            $cartPro->order_id = $order->id;
            $cartPro->user_id = $user_id;
            $cartPro->brand_id = $pro->product->brand_id;
            $cartPro->category_id = $pro->product->category_id;
            $cartPro->product_id = $pro->pro_id;
            $cartPro->bran_commission_percentage = $pro->bran_commission_percentage;
            $cartPro->product_code = $pro->pro_code;
            $cartPro->product_name = $pro->pro_name;
            $cartPro->product_color = $pro->pro_colour;
            $cartPro->product_size = $pro->pro_size;
            $cartPro->product_price = $pro->pro_price;
            $cartPro->product_qty = $pro->pro_quantity;
            $cartPro->vendor_profit = ($pro->pro_quantity * $pro->pro_price) * $pro->bran_commission_percentage / 100;
            $cartPro->save();

            if (isset($pro->pro_size)) {
                DB::table('attributes')->where('product_id', $pro->pro_id)
                    ->where('attributes_size', $pro->pro_size)
                    ->update(['attributes_stock' => DB::raw('attributes_stock -' . $pro->pro_quantity)]);
            } else {
                DB::table('products')->where('id', $pro->pro_id)
                    ->update(['product_quantity' => DB::raw('product_quantity -' . $pro->pro_quantity)]);
            }
        }

        // $commission = OrderDetails::with('brandCommission')->get();

        // foreach($catProducts as $pro){
        //     $cartPro = new VendorProfit();
        //     $cartPro->order_id = $order->id;
        //     $cartPro->user_id = $user_id;
        //     $cartPro->brand_id = $pro->product->brand_id;
        //     $cartPro->product_id = $pro->pro_id;
        //     $cartPro->product_qty = $pro->pro_quantity;
        //     $cartPro->save();

        // }

        $billingAddress = new BillingAddress();

        $billingAddress->user_id = Auth::user()->id;
        $billingAddress->order_id = $order->id;
        $billingAddress->name = $request->billing_name;
        $billingAddress->email = $request->billing_email;
        $billingAddress->mobile = $request->billing_mobile;
        $billingAddress->address = $request->billing_address;
        $billingAddress->city = $request->billing_city;
        $billingAddress->state = $request->billing_state;
        $billingAddress->zip = $request->billing_zip;
        $billingAddress->save();

        $shippingAddress = new ShippingAddress();
        $shippingAddress->user_id = Auth::user()->id;
        $shippingAddress->order_id = $order->id;
        $shippingAddress->shipping_name = $request->shipping_name;
        $shippingAddress->shipping_country = $request->shipping_country;
        $shippingAddress->shipping_mobile = $request->shipping_phone;
        $shippingAddress->shipping_address = $request->shipping_address;
        $shippingAddress->shipping_city = $request->shipping_city;
        $shippingAddress->shipping_state = $request->shipping_state;
        $shippingAddress->shipping_zip = $request->shipping_zip;
        $shippingAddress->shipping_notes = $request->shipping_notes;
        $shippingAddress->save();


        Session::put('order_id', $order->order_id);
        Session::put('status', $order->status);
        Session::put('date', date('d/m/Y'));
        Session::put('grand_total', $data['grand_total']);
        Session::put('payment_method', 'card');
        Session::forget('session_id');

        // Set your Stripe API key
        Stripe::setApiKey(config('services.stripe.secret'));
        $encryptedOrderId = encrypt($order->id); // Encrypt the order ID

        // Calculate the total amount after applying the coupon
        $totalAmountAfterCoupon = ($data['grand_total']);
        // ...

        // Create a new Stripe Checkout Session
        $session = \Stripe\Checkout\Session::create([
            // 'shipping_address_collection' => ['allowed_countries' => ['US', 'CA']],
            // 'shipping_options' => [
            //     [
            //         'shipping_rate_data' => [
            //             'type' => 'fixed_amount',
            //             'fixed_amount' => ['amount' => $data['ajax_delivery_charge'] * 100, 'currency' => 'usd'],
            //             'display_name' => 'Cost of shipping',
            //         ],
            //     ],
            // ],
            'metadata' => ['order_id' => $order->order_id],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => 'Your Product Amount'],
                        'unit_amount' => $totalAmountAfterCoupon * 100, // Amount after applying the coupon
                    ],
                    'quantity' => 1, // Adjust the quantity if necessary
                ],
            ],

            'metadata' => [
               'order_id' => $order->id,
                'vendor_id' => $order->vendor_id,

            ],

            'payment_intent_data' => [
                'metadata' => [
                    'order_id' => $order->id,
                'vendor_id' => $order->vendor_id,
                ]
            ],

            'mode' => 'payment',
            'automatic_tax' => ['enabled' => true], // Enables automatic tax calculation
            'success_url' => route('success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('cancel'),
        ]);

        // Store the session ID in Laravel session
        Session::put('stripe_session_id', $session->id);

        // Redirect the user to the Stripe Checkout page
        return redirect()->away($session->url);

    }

    public function success(Request $request)
    {
        // Get Stripe session ID from the query string
        $session_id = $request->query('session_id');

        if (!$session_id) {
            return redirect()->route('home')->with('error', 'Stripe session ID not found.');
        }

        // Retrieve the latest order for the authenticated user
        $order = Order::where('user_id', Auth::id())->latest()->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        // Fetch Stripe session details using API
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = \Stripe\Checkout\Session::retrieve($session_id);
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Invalid Stripe session.');
        }

        // Get Stripe Tax Amount
        $tax_amount = 0;
        if (!empty($session->total_details) && !empty($session->total_details->amount_tax)) {
            $tax_amount = $session->total_details->amount_tax / 100; // Convert cents to dollars
        }

        // Update Order with Tax Amount
        $order->tax_amount = $tax_amount;
        $order->grand_total += $tax_amount;
        $order->save();

        if (!empty($session->metadata)) {
            $orderProfitAmount = Order::where('id', $session->metadata->order_id)->first();

            $orderForProcessing = Order::with([
                'order_details.product'
            ])->find($orderProfitAmount->id);

            foreach ($orderForProcessing->order_details as $detail) {
                $vendor_profit = new VendorProfit();
                $vendor_profit->vendor_id = $session->metadata->vendor_id;
                $vendor_profit->order_id = $session->metadata->order_id;
                $vendor_profit->profit_amount = $detail->product->product_regular_price * $detail->product_qty;
                $vendor_profit->save();
            }
        }

        // Store values in the session for the success page
        Session::put('tax_amount', $tax_amount);

        // ✅ Send Thank You Email to Customer
        try {
            \Mail::to($order->user_email)->send(new OrderPlacedMail($order));
        } catch (\Exception $e) {
            \Log::error('Failed to send order confirmation email: ' . $e->getMessage());
        }

        // ✅ Send Notification Email to the Vendor
        if ($order->vendor_id) {
            $vendor = User::find($order->vendor_id);

            if ($vendor && $vendor->email) {
                try {
                    \Mail::to($vendor->email)->send(new VendorOrderNotificationMail($order, $vendor));
                } catch (\Exception $e) {
                    \Log::error('Failed to send vendor notification email: ' . $e->getMessage());
                }
            }
        }

        return view('front.success');
    }



    //     public function store(Request $request)
//     {
//         // Validation (can be re-enabled, but consider JavaScript validation for better UX)
//         // $request->validate([
//         //     'billing_name' => 'required',
//         //     'billing_email' => 'required|email',
//         //     'billing_mobile' => 'required',
//         //     'billing_address' => 'required',
//         //     'billing_city' => 'required',
//         //     'billing_state' => 'required',
//         //     'billing_zip' => 'required',
//         // ]);

    //         $data = $request->all();
//         $user_id = Auth::id(); // Use Auth::id() directly
//         $user_email = Auth::user()->email;

    //         // Fetch Vendor ID (improve efficiency if possible)
//         $product = Product::find($data['pro_id']);  // Use find() for ID-based lookup
//         if (!$product) {
//             return back()->with('error', 'Product not found.'); // Handle product not found
//         }
//         $vendor = User::find($product->user_id);  // Use find()
//         if (!$vendor) {
//             return back()->with('error', 'Vendor not found.');  // Handle vendor not found
//         }
//         $vendor_id = $vendor->id;

    //         // Get or set coupon information
//         $coupon_code = Session::get('CouponCode', 'Not Used');
//         $coupon_amount = Session::get('CouponAmount', 0); // Default to 0 if not set

    //         $main_total = $data['grand_total']; // Consider using type casting: (float)$data['grand_total']

    //         // Create Order
//         $order = new Order();
//         $order->order_id = 'O-' . time(); // Use a more robust order ID generator
//         $order->user_id = $user_id;
//         $order->vendor_id = $vendor_id;
//         $order->category_id = $data['category_id'];
//         $order->invoice_id = time(); // Improve invoice ID generation if needed
//         $order->user_email = $user_email;

    //         // Temporarily store billing address details in order for use before Stripe success
//         $order->full_name = $request->billing_name; //billing name here
//         $order->address = $request->billing_address; //billing address here
//         $order->city = $request->billing_city; //billing city here
//         $order->state = $request->billing_state; // billing state here
//         $order->zip = $request->billing_zip; //billing zip here
//         $order->country = $request->billing_country; //billing country here
//         $order->phone = $request->billing_mobile; //billing phone here
//         $order->notes = ''; // no notes because billing addresses have no notes
//         $order->coupon_code = $coupon_code;
//         $order->coupon_amount = $coupon_amount;
//         $order->product_price = $data['product_price'];
//         $order->payment_method = 'card'; // Consider using an enum or constant
//         $order->grand_total = $main_total;
//         $order->delivery_charge = $data['ajax_delivery_charge'];
//         $order->order_date = date('d/m/Y');
//         $order->order_month = date('F');
//         $order->order_year = date('Y');

    //         // Set status based on payment method
//         $order->status = ($request->payment_method != 'card') ? Order::STATUS_PROCESSING : Order::STATUS_PENDING; // Use a constant

    //         $order->save();

    //         $session_id = Session::get('session_id');
//         $cartProducts = Cart::with('product')->where(['session_id' => $session_id])->get();

    //         foreach ($cartProducts as $pro) {
//             $cartPro = new OrderDetails();
//             $cartPro->order_id = $order->id;
//             $cartPro->user_id = $user_id;
//             $cartPro->brand_id = $pro->product->brand_id;
//             $cartPro->category_id = $pro->product->category_id;
//             $cartPro->product_id = $pro->pro_id;
//             $cartPro->bran_commission_percentage = $pro->bran_commission_percentage;
//             $cartPro->product_code = $pro->pro_code;
//             $cartPro->product_name = $pro->pro_name;
//             $cartPro->product_color = $pro->pro_colour;
//             $cartPro->product_size = $pro->pro_size;
//             $cartPro->product_price = $pro->pro_price;
//             $cartPro->product_qty = $pro->pro_quantity;
//             $cartPro->vendor_profit = ($pro->pro_quantity * $pro->pro_price) * $pro->bran_commission_percentage / 100;
//             $cartPro->save();

    //             // Update stock (refactor into a service or repository if complex)
//             if (isset($pro->pro_size)) {
//                 DB::table('attributes')
//                     ->where('product_id', $pro->pro_id)
//                     ->where('attributes_size', $pro->pro_size)
//                     ->update(['attributes_stock' => DB::raw('attributes_stock - ' . $pro->pro_quantity)]);
//             } else {
//                 DB::table('products')
//                     ->where('id', $pro->pro_id)
//                     ->update(['product_quantity' => DB::raw('product_quantity - ' . $pro->pro_quantity)]);
//             }

    //             // Create Vendor Profit
//             $vendor_profit = new VendorProfit();
//             $vendor_profit->brand_id = $pro->product->brand_id;
//             $vendor_profit->vendor_id = $vendor_id;
//             $vendor_profit->order_id = $order->id;
//             $vendor_profit->order_details_id = $cartPro->id;
//             $vendor_profit->profit_amount = ($pro->pro_quantity * $pro->pro_price) - $cartPro->vendor_profit;
//             $vendor_profit->save();
//         }

    //         // Create Billing Address
//         $billingAddress = new BillingAddress();
//         $billingAddress->user_id = $user_id;
//         $billingAddress->order_id = $order->id;
//         $billingAddress->name = $request->billing_name;
//         $billingAddress->email = $request->billing_email;
//         $billingAddress->mobile = $request->billing_mobile;
//         $billingAddress->address = $request->billing_address;
//         $billingAddress->city = $request->billing_city;
//         $billingAddress->state = $request->billing_state;
//         $billingAddress->zip = $request->billing_zip;
//         $billingAddress->save();

    //         // Forget session ID
//         Session::forget('session_id');

    //         // Stripe Configuration
//         Stripe::setApiKey(config('services.stripe.secret'));

    //         // Calculate total amount (ensure correct type)
//         $totalAmountAfterCoupon = (float) $data['grand_total'];

    //         // Create Stripe Checkout Session
//         try {
//             $session = StripeSession::create([
//                 'shipping_address_collection' => ['allowed_countries' => ['US', 'CA']], // Example countries, make configurable
//                 'metadata' => ['order_id' => $order->order_id],
//                 'line_items' => [
//                     [
//                         'price_data' => [
//                             'currency' => 'usd', // Make configurable
//                             'product_data' => ['name' => 'Your Product Amount'],
//                             'unit_amount' => (int) ($totalAmountAfterCoupon * 100), // Convert to cents, ensure integer
//                         ],
//                         'quantity' => 1,
//                     ],
//                 ],
//                 'mode' => 'payment',
//                 'automatic_tax' => ['enabled' => true],
//                 'success_url' => route('success') . '?session_id={CHECKOUT_SESSION_ID}',
//                 'cancel_url' => route('cancel'),
//                 'payment_intent_data' => [
//                     'metadata' => [
//                         'order_id' => $order->order_id,
//                     ]
//                 ],
//             ]);

    //             // Store Stripe session ID
//             Session::put('stripe_session_id', $session->id);

    //             // Redirect to Stripe Checkout
//             return redirect()->away($session->url);

    //         } catch (\Exception $e) {
//             // Handle Stripe exception
//             \Log::error('Stripe Checkout Error: ' . $e->getMessage());
//             return back()->with('error', 'Payment processing failed. Please try again.');
//         }
//     }

    //     public function success(Request $request)
//     {
//         $session_id = $request->query('session_id');

    //         if (!$session_id) {
//             return 'Stripe session ID not found.';
//         }

    //         // // Retrieve the latest order for the current user that is pending
//         // $order = Order::where('user_id', Auth::id())
//         //     ->where('status', Order::STATUS_PENDING) //Ensure only the last pending order is retrieved
//         //     ->latest()
//         //     ->first();
//         //     dd($order);

    //         // if (!$order) {
//         //     return 'Order not found.';
//         // }

    //         Stripe::setApiKey(config('services.stripe.secret'));

    //         try {
//             $session = StripeSession::retrieve($session_id);
// dd($session);
//             // Verify payment status before proceeding
//             if ($session->payment_status !== 'paid') {
//                 return 'Payment was not successful.';
//             }

    //             $tax_amount = 0;
//             if (!empty($session->total_details) && !empty($session->total_details->amount_tax)) {
//                 $tax_amount = $session->total_details->amount_tax / 100;
//             }

    //             $order->tax_amount = $tax_amount;
//             $order->grand_total += $tax_amount;
//             $order->status = Order::STATUS_COMPLETED;  // Update order status
//             $order->save();

    //             Session::put('tax_amount', $tax_amount);

    //             // Extract shipping details from the Stripe Session
//             if (isset($session->shipping_details)) {
//                 $shippingDetails = $session->shipping_details;

    //                 // Find existing shipping address for the user, or create a new one
//                 $shippingAddress = ShippingAddress::where('user_id', Auth::id())->first(); //Find the existing shipping address

    //                 if (!$shippingAddress) {
//                     $shippingAddress = new ShippingAddress(); // if the shipping address doesn't exist then create one
//                 }

    //                 $shippingAddress->user_id = Auth::user()->id;
//                 $shippingAddress->order_id = $order->id;  // Link to the order
//                 $shippingAddress->shipping_name = $shippingDetails->name;
//                 $shippingAddress->shipping_country = $shippingDetails->address->country;
//                 $shippingAddress->shipping_address = $shippingDetails->address->line1 . ' ' . $shippingDetails->address->line2;  // Combine address lines
//                 $shippingAddress->shipping_city = $shippingDetails->address->city;
//                 $shippingAddress->shipping_state = $shippingDetails->address->state;
//                 $shippingAddress->shipping_zip = $shippingDetails->address->postal_code;

    //                 $shippingAddress->shipping_mobile = $order->phone; //billing phone will be updated in shipping phone
//                 $shippingAddress->shipping_notes = $order->notes; //billing notes will be updated in shipping notes
//                 $shippingAddress->save();
//             }
//             // Store values in the session for the success page

    //             Session::put('order_id', $order->order_id);
//             Session::put('status', $order->status);
//             Session::put('date', date('d/m/Y'));
//             Session::put('grand_total', $order->grand_total);
//             Session::put('payment_method', 'card');
//             return view('front.success');

    //         } catch (\Exception $e) {
//             \Log::error('Stripe Session Retrieval Error: ' . $e->getMessage());
//             $order->status = Order::STATUS_FAILED; // Set order to failed status
//             $order->save();
//             return 'Failed to retrieve Stripe session.  Please contact support.';
//         }
//     }

    public function cancel()
    {
        return view('front.cancel');
    }

    public function onlinePayment()
    {
        $session_id = Session::get('session_id');
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $userInformation = User::findorFail($user_id);
            //            $delivery_charge = $request['delivery_charge'];
            $delivery_charge = DeliveryCharge::all();
            ;
            $user_email = Auth::user()->email;
            $userDetails = User::find($user_id);
            $userCart = DB::table('carts')->where(['session_id' => $session_id])->get();
            $cartItem = Cart::where('session_id', $session_id)->sum('pro_quantity');
            foreach ($userCart as $key => $product) {
                $productDetails = Product::where('id', $product->pro_id)->first();
                $userCart[$key]->image = $productDetails->product_thumbnail_image;
            }
            // return view('wayshop.products.order_review')->with(compact('userDetails','shippingDetails','userCart'));
            return view('front.online-payment')->with(compact('userInformation', 'userDetails', 'userCart', 'delivery_charge', 'cartItem'));
        } else {
            return view('front.checkout');
        }
    }

}
