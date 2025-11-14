<?php

namespace App\Http\Controllers;

use App\Models\itemCategory;
use Illuminate\Http\Request;

class ItemCategoryController extends Controller
{
    public function index() {

        $categories = itemCategory::all();

        return view('content.items.categoryHome', [
            'title' => 'Item Category',
            'pageTitle' => 'Item Category',
            'pageSubTitle' => 'Item Category',
            'categories'=> $categories
        ]);
    }

    public function newPost(Request $request) {

        $create = itemCategory::create([
            'CategoryName' => $request->categoryName
        ]);

        return response()->json([
            'message' => 'Category saved successfully: ' . $request->categoryName
        ]);
    }
}
