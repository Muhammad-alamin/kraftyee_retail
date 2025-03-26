@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <form action="{{route('products.update', encrypt($product->id))}}" method="post" class="gy-3" enctype="multipart/form-data">
                            @csrf
                            @method('PUT') <!-- or PATCH -->
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-12">
                                <div class="">
                                    @if(session('success'))
                                        <div class="alert alert-danger">
                                            {{session()->get('success')}}
                                        </div>
                                    @endif
                                    <div class="card-inner">
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Category Name</label>
                                                        <div class="form-control-wrap">
                                                            <select class=" form-control" name="category_id" id="category" data-search="on">
                                                                <option selected="" disabled="" >Select Category</option>
                                                                @foreach($categories as $key=>$category)
                                                                    <option  @if(old('category_id',isset($product)?$product->category_id:null)  == $category->id) selected @endif value="{{$category->id}}">{{$category->category_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('category_id')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            @if (isset($product->sub_cat_id))
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="default-06">Parent Sub category Name</label>
                                                    <div class="form-control-wrap ">
                                                        <div class="form-control-select">
                                                            <select class="form-control" name="parent_sub_cat" id="parent_sub_cat">
                                                                @foreach($parent_cat as $key=>$parent_cat)
                                                                <option  @if(old('parent_sub_cat_id',isset($product)?$product->parent_sub_cat_id:null)  == $parent_cat->id) selected @endif value="{{$parent_cat->id}}">{{$parent_cat->sub_cat_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('parent_sub_cat')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            @if (isset($product->child_sub_cat_id))
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="default-06">Child Sub category Name</label>
                                                    <div class="form-control-wrap ">
                                                        <div class="form-control-select">
                                                            <select class="form-control" name="child_sub_cat" id="child_sub_cat">
                                                                @foreach($child_cat as $key=>$child_cat)
                                                                <option  @if(old('parent_sub_cat_id',isset($product)?$product->child_sub_cat_id:null)  == $child_cat->id) selected @endif value="{{$child_cat->id}}">{{$child_cat->child_sub_cat_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('child_sub_cat')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_name" class="form-label">Product Name</label>
                                                            <input type="text" class="form-control" name="product_name" id="product_name" value="{{old('product_name', isset($product)?$product->product_name:null)}}" placeholder="Enter Product name">
                                                            @error('product_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="sku" class="form-label">Product SKU </label>
                                                            <input type="text" class="form-control" name="sku" id="sku" value="{{old('sku', isset($product)?$product->product_sku:null)}}" placeholder="Enter Product SKU">
                                                            @error('sku')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="hs_code" class="form-label">HS Code</label>
                                                            <input type="text" class="form-control" name="hs_code" id="hs_code" value="{{old('hs_code', isset($product)?$product->hs_code:null)}}" placeholder="Enter HS Code">
                                                            @error('hs_code')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_description" class="form-label">Product Description</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="product_description" id="product_description"  placeholder="Enter product Description"> {{old('product_description', isset($product)?$product->product_description:null)}} </textarea>
                                                            @error('product_description')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_code" class="form-label">Product Code</label>
                                                            <input type="text" class="form-control" name="product_code" id="product_code" value="{{old('product_code', isset($product)?$product->product_code:null)}}" placeholder="Enter product Code">
                                                            @error('product_code')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="hs_code" class="form-label">Shipping Price</label>
                                                            <input type="text" class="form-control" name="shipping_price" id="shipping_price" value="{{old('shipping_price', isset($product)?$product->shipping_price:null)}}" placeholder="Enter Shipping Amount">
                                                            @error('shipping_price')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="shipping_weight" class="form-label">Shipping Weight</label>
                                                            <input type="text" class="form-control" name="shipping_weight" id="shipping_weight" value="{{old('shipping_weight', isset($product)?$product->shipping_weight:null)}}" placeholder="Enter Shipping Weight">
                                                            @error('shipping_weight')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="shipping_time">Shipping Time</label>
                                                        <div class="form-control-wrap">
                                                            <div class="form-control-select">
                                                                <select class="form-control" name="shipping_time" id="shipping_time">
                                                                    <option selected disabled>Select Shipping Time</option>
                                                                    <option value="15-45 days" {{ old('shipping_time', $product->shipping_time) == '15-45 days' ? 'selected' : '' }}>15-45 days</option>
                                                                    <option value="5-7 days" {{ old('shipping_time', $product->shipping_time) == '5-7 days' ? 'selected' : '' }}>5-7 days</option>
                                                                </select>
                                                                @error('shipping_time')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_regular_price" class="form-label">Product Regular Price</label>
                                                            <input type="text" class="form-control" name="product_regular_price" id="product_regular_price" value="{{old('product_regular_price', isset($product)?$product->product_regular_price:null)}}" placeholder="Enter Product Regular price">
                                                            @error('product_regular_price')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_quantity" class="form-label">Product Quantity</label>
                                                            <input type="text" class="form-control" name="product_quantity" id="product_quantity" value="{{old('product_quantity', isset($product)?$product->product_quantity:null)}}" placeholder="Enter Product quantity">
                                                            @error('product_quantity')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="product_status" class="form-label">Product Status</label>
                                                            <div class="form-check">
                                                                <input type="radio" name="product_status" class="form-check-input" @if(old('product_status',isset($product)?$product->product_status:null)  == 'Active') checked @endif value="Active" id="Active">
                                                                <label  for="active">Active</label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input type="radio" name="product_status" class="form-check-input" @if(old('product_status',isset($product)?$product->product_status:null)  == 'Inactive') checked @endif value="Inactive" id="Inactive">
                                                                <label for="inactive">Inactive</label>
                                                            </div>
                                                            @error('product_status')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="featured_product" class="form-check-input" @if(old('featured_product',isset($product)?$product->featured_products:null)  == 1) checked @endif value="1" id="featured_product">
                                                            <label  for="featured_product">Featured Product</label>
                                                            @error('featured_product')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="best_selling" class="form-check-input" @if(old('best_selling',isset($product)?$product->best_selling_products:null)  == 1) checked @endif value="1" id="best_selling">
                                                            <label  for="best_selling">Best Selling</label>
                                                            @error('best_selling')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="popular_product" class="form-check-input"   @if(old('popular_product',isset($product)?$product->popular_products:null)  == 1) checked @endif value="1" id="popular_product">
                                                            <label  for="popular_product">Popular Products</label>
                                                            @error('popular_product')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">Upload Thumbnail Image</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="thumbnail_image" id="images" multiple class="custom-file-input" >
                                                                <label class="custom-file-label" for="customFile"></label>
                                                                @error('thumbnail_image')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @if (isset($product))
                                                <img src="{{asset('images/products/' . $product->product_thumbnail_image)}}" style="width: 80px;">
                                            @endif
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">Upload Product Multiple Image</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="images[]" id="images" multiple class="custom-file-input" >
                                                                <label class="custom-file-label" for="customFile"></label>
                                                                @error('images')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @php($images = json_decode($product->product_image))
                                            @if(isset($images))
                                            @foreach($images as $eachimage)
                                            @if (isset($eachimage))
                                                <img src="{{asset('images/products/'. $eachimage)}}" style="width: 80px;">
                                            @endif
                                            @endforeach
                                            @endif

                                        </div>
                                    </div>
                                </div><!-- card -->
                            </div>
                            <br>
                                <div class="col-lg-12">
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">Product Varient/ <strong class="text-primary small">(if you have)</strong></h3>
                                            </div>
                                        </div>
                                        <br>
                                        @if(session('error'))
                                            <div class=" alert alert-danger">
                                                {{session()->get('error')}}
                                            </div>
                                        @endif

                                        @if(session('success'))
                                            <div class=" alert alert-success">
                                                {{session()->get('success')}}
                                            </div>
                                        @endif
                                    </div><!-- .nk-block-head -->
                                    <div class="profile-ud-list">
                                        <div class="profile-ud-item">
                                            <div class="field_wrapper">
                                                @if(isset($product->attributes) && count($product->attributes) > 0)
                                                    @foreach ($product->attributes as $attributes)
                                                            <div style="display: flex">
                                                                <input type="text" name="product_sku[]" value="{{ old('product_sku', $attributes->attributes_sku) }}" class="form-control" placeholder="SKU" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_colour[]" value="{{ old('product_colour', $attributes->attributes_colour) }}" class="form-control" placeholder="Colour" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_size[]" value="{{ old('product_size', $attributes->attributes_size) }}" class="form-control" placeholder="Size" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_price[]" value="{{ old('product_price', $attributes->attributes_price) }}" class="form-control" placeholder="Price" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_stock[]" value="{{ old('product_stock', $attributes->attributes_stock) }}" class="form-control" placeholder="Stock" style="width: 120px; margin-right: 5px;"/>
                                                                <a href="javascript:void(0);" class="add_button btn btn-success btn-sm" title="Add field">Add</a>
                                                            </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <br>
                                <div class="">
                                    <div class="card-inner">
                                        <div class="card-head">
                                            <h3 class="nk-block-title page-title">Product Seo</h3>
                                        </div>
                                        <br>
                                        <div class="row g-4">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_title" class="form-label">Seo title</label>
                                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($product)?$product->seo_title:null) }}" placeholder="Enter Seo title">
                                                        @error('seo_title')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                                $seoKeywords = old('seo_keywords', $product->seo_keywords);
                                                if (is_string($seoKeywords)) {
                                                    $seoKeywords = json_decode($seoKeywords);
                                                }
                                            ?>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_keywords" class="form-label">Seo Keyword</label>
                                                        <div id="keywords-container">
                                                            <input type="text" class="keyword-input" name="seo_keywords" id="seo_keywords" placeholder="Enter Seo keyword" value="{{ implode(',', (array) old('seo_keywords', json_decode($product->seo_keywords, true) ?? [])) }}">
                                                        </div>
                                                        @error('seo_keywords')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <style>
                                                .keyword-input {
                                                    border: 1px solid #ccc; /* add border */
                                                    border-radius: 5px; /* add border radius */
                                                    outline: none;
                                                    background: #ffffff;
                                                    width: calc(100% - 20px);
                                                    padding: 5px;
                                                    margin-bottom: 10px;
                                                }

                                                .keyword-item {
                                                    display: inline-block;
                                                    background-color: #f0f0f0;
                                                    padding: 5px 10px;
                                                    margin-right: 5px;
                                                    margin-bottom: 5px;
                                                    border-radius: 5px;
                                                }

                                                .keyword-remove {
                                                    cursor: pointer;
                                                    margin-left: 5px;
                                                }

                                                .keyword-container {
                                                    display: flex;
                                                    flex-wrap: wrap;
                                                    align-items: center;
                                                }
                                                </style>

                                                <script>
                                                    // Function to add keyword
                                                    function addKeyword(keyword) {
                                                        if (keyword.trim() !== '') {
                                                            var keywordContainer = document.getElementById('keywords-container');
                                                            var keywordItem = document.createElement('div');
                                                            keywordItem.classList.add('keyword-item');
                                                            keywordItem.textContent = keyword;

                                                            var hiddenInput = document.createElement('input');
                                                            hiddenInput.type = 'hidden';
                                                            hiddenInput.name = 'seo_keywords[]'; // Use array notation for multiple keywords
                                                            hiddenInput.value = keyword; // Set the value of hidden input to the keyword

                                                            var keywordRemove = document.createElement('span');
                                                            keywordRemove.classList.add('keyword-remove');
                                                            keywordRemove.textContent = 'x';
                                                            keywordRemove.addEventListener('click', function() {
                                                                keywordItem.remove();
                                                            });

                                                            keywordItem.appendChild(hiddenInput);
                                                            keywordItem.appendChild(keywordRemove);
                                                            keywordContainer.appendChild(keywordItem);
                                                        }
                                                    }

                                                    // Add event listener to input for adding keywords
                                                    document.getElementById('seo_keywords').addEventListener('keypress', function(event) {
                                                        if (event.key === 'Enter') {
                                                            event.preventDefault();
                                                            addKeyword(event.target.value);
                                                            event.target.value = '';
                                                        }
                                                    });

                                                    // Populate existing keywords when page loads
                                                    window.addEventListener('DOMContentLoaded', function() {
                                                        var existingKeywords = {!! json_encode(old('seo_keywords', [])) !!};
                                                        existingKeywords.forEach(function(keyword) {
                                                            addKeyword(keyword);
                                                        });
                                                    });
                                                </script>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_description" class="form-label">Seo Description</label>
                                                        <textarea class="form-control no-resize" name="seo_description" id="seo_description" placeholder="Enter Seeo Description">{{ old('seo_description', isset($product)?$product->seo_description:null) }}</textarea>
                                                        @error('seo_description')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- card -->
                                <br>
                                <div class="profile-ud wider">
                                    <div class="form-group mt-2">
                                        <button type="submit" class="btn btn-lg btn-primary">Submit</button>
                                    </div>
                                </div>
                        </div><!-- .nk-block -->
                    </form>
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
<script
    src="https://code.jquery.com/jquery-3.6.0.js"
    integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
    crossorigin="anonymous">

</script>

<script type="text/javascript">

    $(document).ready(function() {

        $("#add-more").click(function(){
            var html = $(".copy").html();
            $(".after-add-more").after(html);
        });

        $("body").on("click",".remove",function(){
            $(this).parents(".control-group").remove();
        });

    });

</script>



<script type="text/javascript">
    $(document).ready(function(){
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.field_wrapper'); //Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="product_sku[]"  value="" class="form-control" placeholder="SKU" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_colour[]"  value="" class="form-control" placeholder="Colour" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_size[]"  value="" class="form-control" placeholder="Size" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_price[]"  value="" class="form-control" placeholder="price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_stock[]"  value="" class="form-control" placeholder="Stock" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><a href="javascript:void(0);" class="remove_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; //New input field html
        var x = 1; //Initial field counter is 1

        //Once add button is clicked
        $(addButton).click(function(){
            //Check maximum number of input fields
            if(x < maxField){
                x++; //Increment field counter
                $(wrapper).append(fieldHTML); //Add field html
            }
        });

        //Once remove button is clicked
        $(wrapper).on('click', '.remove_button', function(e){
            e.preventDefault();
            $(this).parent('div').remove(); //Remove field html
            x--; //Decrement field counter
        });
    });
</script>


<script type="text/javascript">
    $(document).ready(function () {
        // Function to show or hide the min quantity field based on the range selector value
        $('.field_range_wrapper').on('change', '.range-selector', function () {
            var minValueField = $(this).siblings('.min-quantity');
            if ($(this).val() === '>=' || $(this).val() === '>') {
                $(minValueField).hide();
            } else {
                $(minValueField).show();
            }
        });

        // Setting up the rest of the script for adding and removing fields
        var maxField = 10; // Input fields increment limitation
        var addButton = $('.add_range_button'); // Add button selector
        var wrapper = $('.field_range_wrapper'); // Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="min_quantity_range[]"  value="" class="form-control min-quantity" placeholder="Min Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><select class="form-select form-control form-control-lg range-selector" name="selector_range[]" id="selector_range" style="width: 150px; margin-right: 5px; margin-top: 5px; padding:0px"><option selected disabled>Range Selector</option><option value="-">To (-)</option><option value=">="> More than or equal (>=)</option><option value=">">More than (>)</option></select><input type="text" name="max_quantity_range[]"  value="" class="form-control" placeholder="Max Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="price_range[]"  value="" class="form-control" placeholder="Price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><a href="javascript:void(0);" class="remove_range_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; // New input field HTML; // Replace with your new input field HTML
        var x = 1; // Initial field counter is 1

        // Once add button is clicked
        $(document).on('click', '.add_range_button', function () {
            // Check maximum number of input fields
            if (x < maxField) {
                x++; // Increment field counter
                $(wrapper).append(fieldHTML); // Add field HTML
            }
        });

        // Once remove button is clicked
        $(wrapper).on('click', '.remove_range_button', function (e) {
            e.preventDefault();
            $(this).parent('div').remove(); // Remove field HTML
            x--; // Decrement field counter
        });

        // Initially hide or show the min quantity field based on the existing selector range value
        $('.field_range_wrapper .range-selector').each(function() {
            var minValueField = $(this).siblings('.min-quantity');
            if ($(this).val() === '>=' || $(this).val() === '>') {
                $(minValueField).hide();
            } else {
                $(minValueField).show();
            }
        });
    });
</script>
