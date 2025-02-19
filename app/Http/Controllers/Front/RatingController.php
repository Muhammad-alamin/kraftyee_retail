<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Model\OrderDetails;
use App\Model\Rating;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Image;
use MongoDB\Driver\Session;

class RatingController extends Controller
{
    public function addRating(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            // Check if the user is authenticated
            if (!Auth::check()) {
                Toastr::warning('Login to rate this product', 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }

            $userId = Auth::user()->id;
            $productId = $data['pro_id'];

            // Check if the user has ordered this product
            $hasOrdered = OrderDetails::where('user_id', $userId)
                                    ->where('product_id', $productId)
                                    ->exists();

            if (!$hasOrdered) {
                Toastr::error('You can only rate products that you have purchased.', 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }

            // Check if the user has already rated this product
            $ratingCount = Rating::where(['user_id' => $userId, 'product_id' => $productId])->count();
            if ($ratingCount > 0) {
                Toastr::error('Your rating already exists for this product.', 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }

            // Add the rating
            $rating = new Rating();
            $rating->rating = $data['rating'];
            $rating->user_id = $userId;
            $rating->product_id = $productId;
            $rating->review = $data['review'];
            $rating->rating_status = 'Active';
            $rating->rating_approval = 'Unapproved';

            // Handle image upload
            $getProduct = [];
            if ($request->hasFile('image')) {
                $products = $request->file('image');
                foreach ($products as $eachProduct) {
                    $path = 'images/rating/images/';
                    $file_name = rand(0000,9999) . '-' . $eachProduct->getClientOriginalName();
                    $eachProduct->move($path, $file_name);
                    $getProduct[] = $file_name;
                }
                $rating->rating_image = json_encode($getProduct);
            }

            $rating->save();
            Toastr::success('Thanks for rating this product! It will be shown once approved.', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

}
