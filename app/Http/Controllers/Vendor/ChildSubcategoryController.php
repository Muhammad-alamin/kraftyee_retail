<?php

namespace App\Http\Controllers\Vendor;

use App\ChildSubCategories;
use App\Http\Controllers\Controller;
use App\Model\Category;
use App\ParentSubCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChildSubcategoryController extends Controller
{
    public function getSubCat($id){
        $parent_sub_cat = ParentSubCategories::where('parent_category_id',$id)->get();
        return response()->json($parent_sub_cat);
    }

    public function getChildSubCat($id){
        $parent_sub_cat = ChildSubCategories::where('sub_cat_id',$id)->get();
        return response()->json($parent_sub_cat);
    }

}
