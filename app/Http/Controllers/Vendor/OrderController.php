<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Model\Brand;
use App\Model\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class OrderController extends Controller
{
    public function index(Request $request){

        $data['title'] = 'Oder List';
        $data['orders'] = Order::with('brand')->get();

        return view('vendor.order.orderList',$data);

    }

    public function show ($id){
        $order_id = Crypt::decryptString($id);
        $data['title'] = 'Order Details';
//        $data['orderDetails'] = OrderDetails::with('brandCommission')->get();
        $data['order'] = Order::with(['order_details' => function($brandCommission){
            return $brandCommission->with('brandCommission');
        }])->find($order_id);
        return view('vendor.order.orderDetails',$data);
    }

    public function dailyReport(Request $request){
        $data['title'] = 'Daily Report';

        // Check if the authenticated user's ID matches the vendor_id
        if (\auth()->check()) {
            $order = Order::where('vendor_id', \auth()->user()->id);
            $append = [];

            if ($request->daily_report != null) {
                $order = $order->where('order_date', 'like', '%' . $request->daily_report . '%');
                $append['daily_report'] = $request->daily_report;
            } else {
                $date = date('d/m/y');
                $order = $order->where('order_date', $date);
            }

            $data['orders'] = $order->orderBy('id', 'desc')->paginate(10)->appends($append);
        }

        return view('vendor.sales_report.daily', $data);
    }

    public function monthlyReport(Request $request){
        $data['title'] = 'Monthly Report';

        // Ensure we're querying orders for the authenticated vendor
        if (\auth()->check()) {
            $order = Order::with('brand')->where('vendor_id', \auth()->user()->id);
            $append = [];

            if ($request->has('monthly_report') && $request->monthly_report != null) {
                $order = $order->where('order_month', 'like', '%' . $request->monthly_report . '%');
                $append['monthly_report'] = $request->monthly_report;
            }

            if ($request->has('yearly_report') && $request->yearly_report != null) {
                $order = $order->where('order_year', 'like', '%' . $request->yearly_report . '%');
                $append['yearly_report'] = $request->yearly_report;
            }

            // Default to current month if no filters are provided
            if ($request->monthly_report == null && $request->yearly_report == null) {
                $date = date('F');
                $order = $order->where('order_month', $date);
            }

            $data['orders'] = $order->orderBy('id', 'desc')->paginate(10)->appends($append);
        }

        return view('vendor.sales_report.monthly', $data);
    }
    public function yearlyReport(Request $request){
        $data['title'] = 'Yearly Report';

        // Ensure we're querying orders for the authenticated vendor
        if (\auth()->check()) {
            $order = Order::with('brand')->where('vendor_id', \auth()->user()->id);
            $append = [];

            if ($request->has('yearly_report') && $request->yearly_report != null) {
                $order = $order->where('order_year', 'like', '%' . $request->yearly_report . '%');
                $append['yearly_report'] = $request->yearly_report;
            }

            // Default to current year if no filter is provided
            if ($request->yearly_report == null) {
                $date = date('Y');
                $order = $order->where('order_year', $date);
            }

            $data['orders'] = $order->orderBy('id', 'desc')->paginate(10)->appends($append);
        }

        return view('vendor.sales_report.yearly', $data);
    }
}
