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

            $vendor_profit = new VendorProfit();
            $vendor_profit->brand_id = $pro->product->brand_id;
            $vendor_profit->vendor_id = $vendor_id->user_id;
            $vendor_profit->order_id = $order->id;
            $vendor_profit->order_details_id = $cartPro->id;
            $vendor_profit->profit_amount = ($pro->pro_quantity * $pro->pro_price) - $cartPro->vendor_profit;
            $vendor_profit->save();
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

        // stripe line items products fetch from loop

        // Get coupon amount from session (ensure it's numeric)
        $coupon_amount = Session::get('CouponAmount', 0);
        $grand_total = $data['grand_total'] - $coupon_amount; // Subtract coupon from total

        // Ensure grand total does not go below zero
        if ($grand_total < 0) {
            $grand_total = 0;
        }

        // Stripe line items (products)
        $product = [];
        $catProducts = Cart::with('product')->where(['session_id' => $session_id])->get();

        foreach ($catProducts as $pro) {
            $product[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $pro->pro_name],
                    'unit_amount' => $pro->pro_price * 100, // Convert to cents
                ],
                'quantity' => $pro->pro_quantity,
            ];
        }

        // Apply discount as a negative line item if coupon is used
        if ($coupon_amount > 0) {
            $product[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Coupon Discount'],
                    'unit_amount' => -($coupon_amount * 100), // Negative discount amount in cents
                ],
                'quantity' => 1, // Single discount applied
            ];
        }

        // Create a new Stripe Checkout Session
        $session = \Stripe\Checkout\Session::create([
            'shipping_options' => [
                [
                    'shipping_rate_data' => [
                        'type' => 'fixed_amount',
                        'fixed_amount' => ['amount' => $data['ajax_delivery_charge'] * 100, 'currency' => 'usd'],
                        'display_name' => 'Cost of shipping',
                    ],
                ],
            ],
            'metadata' => ['order_id' => $order->order_id],
            'line_items' => $product, // Updated list with discount applied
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

        // Retrieve the latest order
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

        // 🟢 Store values in the session for the success page
        Session::put('tax_amount', $tax_amount);

        return view('front.success');
    }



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
