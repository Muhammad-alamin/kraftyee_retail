<?php

namespace App\Http\Controllers\Vendor;

use App\ChildSubCategories;
use App\Http\Controllers\Controller;
use App\Mail\VendorProductApprovalRequest;
use App\Model\Attributes;
use App\Model\Brand;
use App\Model\Category;
use App\Model\Product;
use App\ParentSubCategories;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Mail;
use phpDocumentor\Reflection\DocBlock\Tags\Return_;
use function GuzzleHttp\Promise\all;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['products'] = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('users', 'products.user_id', 'users.id')
            ->select('categories.category_name', 'users.name', 'products.*')
            ->orderBy('products.id', 'DESC')
            ->get();
        return view('vendor.product.index', $data);
    }

    public function details($id)
    {
        $data['product'] = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('users', 'products.user_id', 'users.id')
            ->select('categories.category_name', 'users.name', 'products.*')
            ->where('products.id', $id)
            ->first();
        return view('vendor.product.details', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['categories'] = Category::all();
        $data['users'] = User::all();
        $data['brands'] = Brand::all();
        return view('vendor.product.create', $data);
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('products.index');
        } else {
            $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'thumbnail_image' => 'mimes:jpeg,png,webp',
                'product_regular_price' => 'required',
                'product_quantity' => 'required',
                'product_status' => 'required',
                'hs_code' => 'required',
                'shipping_price' => 'required',
                'shipping_weight' => 'required',
                //            'video' => 'mimes:mp4,ogx,oga,ogv,ogg,webm',
            ]);

            $data = new Product();

            $data->category_id = $request->category_id;
            $data->user_id = auth()->user()->id;
            $data->sub_cat_id = $request->parent_sub_cat;
            $data->child_sub_cat_id = $request->child_sub_cat;
            $data->product_name = $request->product_name;
            $data->product_description = $request->product_description;
            $data->product_sku = $request->sku; // correct the form name here
            $data->product_code = $request->product_code;
            $data->hs_code = $request->hs_code;
            $data->shipping_price = $request->shipping_price;
            $data->shipping_weight = $request->shipping_weight;
            $data->shipping_time = $request->shipping_time;
            $data->product_regular_price = $request->product_regular_price;
            $data->product_quantity = $request->product_quantity;
            $data->product_status = $request->product_status;
            $data->featured_products = $request->has('featured_product') ? 1 : 0;
            $data->best_selling_products = $request->has('best_selling') ? 1 : 0;
            $data->popular_products = $request->has('popular_product') ? 1 : 0;
            $data->created_at = \Carbon\Carbon::now()->toDateTimeString();

            // Set SEO attributes
            $data->seo_title = $request->seo_title;
            $data->seo_description = $request->seo_description;
            // Handle keywords if stored as an array
            if ($request->has('seo_keywords')) {
                $seoKeywords = json_encode($request->seo_keywords);
                $data->seo_keywords = $seoKeywords;
            }

            $getProduct = [];
            if ($request->hasFile('images')) {
                $products = $request->file('images');

                foreach ($products as $eachProduct) {
                    $path = 'images/products/';
                    $file_name = rand(0000, 9999) . '-' . $eachProduct->getClientOriginalName();
                    $eachProduct->move($path, $file_name);
                    //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                    $getProduct[] = $file_name;

                }

                $singleProduct = json_encode($getProduct);

                $data->product_image = $singleProduct;

            }
            if ($request->hasFile('thumbnail_image')) {

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000, 9999) . '-' . $img->getFilename() . '.' . $img->getClientOriginalExtension();
                // Image::make($img)->resize(700, 650)->save(public_path('images/products/').$file_name);
                $img->move($path, $file_name);


                $data->product_thumbnail_image = $file_name;

            }
            $data->Save();


            $d = $request->all();
            foreach ($d['product_sku'] as $key => $val) {
                if (!empty($val)) {

                    $attribute = new Attributes();
                    $attribute->product_id = $data->id;
                    $attribute->attributes_sku = $val;
                    $attribute->attributes_colour = $d['product_colour'][$key];
                    $attribute->attributes_size = $d['product_size'][$key];
                    $attribute->attributes_price = $d['product_price'][$key];
                    $attribute->attributes_stock = $d['product_stock'][$key];
                    $attribute->save();
                }
            }

            $adminEmail = User::where('role_as', 'admin')->value('email');
            Mail::to($adminEmail)->send(new VendorProductApprovalRequest(auth()->user(), $data));
            session()->flash('error', 'Product submitted successfully. Please wait for admin approval.');
            return redirect()->route('products.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Product::with(['attributes'])->findOrFail($id);
        // dd($product);
        $categories = Category::all();
        $parent_cat = ParentSubCategories::all();
        $child_cat = ChildSubCategories::all();
        $data['brands'] = Brand::all();
        return view('vendor.product.edit', $data, compact('product', 'categories', 'parent_cat', 'child_cat'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('products.index');
        } else {
            $request->validate([
                'category_id' => 'required',
                'product_name' => 'required',
                'product_image' => 'mimes:jpeg,png,webp',
                'thumbnail_image' => 'mimes:jpeg,png,webp',
                'product_regular_price' => 'required',
                'hs_code' => 'required',
                'shipping_price' => 'required',
                'shipping_weight' => 'required',
            ]);
            $d_id = decrypt($id);
            $product = Product::find($d_id);

            $product->category_id = $request->category_id;
            $product->user_id = auth()->user()->id;
            $product->sub_cat_id = $request->parent_sub_cat;
            $product->child_sub_cat_id = $request->child_sub_cat;
            $product->product_name = $request->product_name;
            $product->product_description = $request->product_description;
            $product->product_sku = $request->sku;
            $product->product_code = $request->product_code;
            $product->hs_code = $request->hs_code;
            $product->shipping_price = $request->shipping_price;
            $product->shipping_weight = $request->shipping_weight;
            $product->shipping_time = $request->shipping_time;
            $product->product_regular_price = $request->product_regular_price;
            $product->product_quantity = $request->product_quantity;
            $product->product_status = $request->product_status;
            $product->product_approval = 'Approved';
            $product->featured_products = $request->has('featured_product') ? 1 : 0;
            $product->best_selling_products = $request->has('best_selling') ? 1 : 0;
            $product->popular_products = $request->has('popular_product') ? 1 : 0;

            // Update SEO attributes
            $product->seo_title = $request->seo_title;
            $product->seo_description = $request->seo_description;
            // Handle keywords if stored as an array
            if ($request->has('seo_keywords')) {
                $seoKeywords = json_encode($request->seo_keywords);
                $product->seo_keywords = $seoKeywords;
            } else {
                $product->seo_keywords = null; // Set to null if not provided
            }

            if ($request->hasFile('thumbnail_image')) {

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000, 9999) . '-' . $img->getFilename() . '.' . $img->getClientOriginalExtension();
                $img->move($path, $file_name);


                if ($product->product_thumbnail_image != null && file_exists($product->product_thumbnail_image)) {
                    unlink($product->product_thumbnail_image);
                }

                $product->product_thumbnail_image = $path . '/' . $file_name;

            }

            $getProduct = [];
            if ($request->hasFile('images')) {
                $products = $request->file('images');

                foreach ($products as $eachProduct) {
                    $path = 'images/products/';
                    $file_name = rand(0000, 9999) . '-' . $eachProduct->getClientOriginalName();
                    $eachProduct->move($path, $file_name);
                    //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                    $getProduct[] = $file_name;
                }
                $images = json_decode($product->product_image);
                $path = 'images/products/';
                if (isset($images)) {
                    foreach ($images as $eachImage) {
                        unlink($path . $eachImage);
                    }
                }

                $singleProduct = json_encode($getProduct);

                $product->product_image = $singleProduct;

            }

            $product->save();

            $d = $request->all();
            $attributes = Attributes::where('product_id', $id)->get();

            if (isset($d['product_sku'])) {
                foreach ($d['product_sku'] as $key => $skuData) {
                    if (!empty($skuData)) {
                        if (isset($attributes[$key])) {
                            $sku = $attributes[$key];
                        } else {
                            $sku = new Attributes();
                            $sku->product_id = $id;
                        }

                        $sku->attributes_sku = $d['product_sku'][$key];
                        $sku->attributes_colour = $d['product_colour'][$key];
                        $sku->attributes_size = $d['product_size'][$key];
                        $sku->attributes_price = $d['product_price'][$key];
                        $sku->attributes_stock = $d['product_stock'][$key];
                        $sku->save();
                    }
                }
            }
            session()->flash('success', 'Product Updated Successfully');
            return redirect()->route('products.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {


    }

    public function delete($id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('products.index');
        } else {

            $product = Product::find($id);

            $images = json_decode($product->product_image);
            $path = 'images/products/';

            foreach ($images as $eachImage) {
                unlink($path . $eachImage);
            }
            Product::destroy($id);
            session()->flash('success', 'Product Deleted Successfully');
            return redirect()->route('products.index');
        }
    }

    public function productList()
    {
        $data['products'] = DB::table('products')
            ->join('categories', 'products.category_id', 'categories.id')
            ->join('users', 'products.user_id', 'users.id')
            ->join('brands', 'products.brand_id', 'brands.id')
            ->select('categories.category_name', 'users.name', 'brands.brand_name', 'products.*')
            ->orderBy('products.id', 'DESC')
            ->get();
        return view('vendor.stock.product', $data);
    }

    public function stockEdit($id)
    {
        $product_id = Crypt::decryptString($id);
        $data['product'] = Product::find($product_id);
        return view('vendor.stock.edit', $data);
    }

    public function stockUpdate(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('stock.product');
        } else {
            $request->validate([
                'product_quantity' => 'required',
            ]);
            $product_id = Crypt::decryptString($id);
            $product = Product::find($product_id);

            $product->product_quantity = $request->product_quantity;
            $product->save();
            session()->flash('success', 'Stock Updated Successfully');
            return redirect()->route('stock.product');
        }
    }
}
