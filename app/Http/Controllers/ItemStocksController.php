<?php

namespace App\Http\Controllers;

use App\Models\itemCategory;
use App\Models\itemStock;
use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;

class ItemStocksController extends Controller
{
    public function index() {

        $items = itemStock::all();

        return view('content.items.stockHome', [
            'title' => 'Item Stocks',
            'pageTitle' => 'Item Stocks',
            'pageSubTitle' => 'Item Stocks',
            'items'=> $items
        ]);
    }

    public function categoryList(){

        // dd(itemCategory::select('CategoryId', 'CategoryName'));
        
        return response()->json(itemCategory::select('CategoryId', 'CategoryName')->get());
    }

    public function getUsers()
    {
        return User::select('UserId', 'UserName')->get();
    }


    public function newItem(request $request) {

        // dd($request->all());

        itemStock::create([
            'ItemName' => $request->itemName,
            'ItemQuantity' => $request->itemQuantity,
            'ItemPrice'=> $request->itemPrice,
            'CategoryId' => $request->itemCategory,
            'UserId' => $request->userId

        ]);

        return response()->json([
            'message' => 'Item saved successfully: ' . $request->itemName
        ]);
    }

    public function updateItem(Request $request)
    {
        $request->validate([
            'id'       => 'required|integer',
            'name'     => 'required|string',
            'price'    => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        $item = ItemStock::findOrFail($request->id);

        $item->update([
            'ItemName'     => $request->name,
            'ItemPrice'    => $request->price,
            'ItemQuantity' => $request->quantity,
        ]);

        return response()->json([
            'message' => 'Item updated successfully!'
        ]);
    }

}
