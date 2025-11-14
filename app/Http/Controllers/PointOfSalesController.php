<?php

namespace App\Http\Controllers;

use App\Models\itemStock;
use App\Models\transaction;
use App\Models\transactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PointOfSalesController extends Controller
{
    public function index() {

        return view('content.pos.pos', [
            'title' => 'Point Of Sales',
            'pageTitle' => 'Point Of Sales',
            'pageSubTitle' => 'Point Of Sales',
        ]);
    }

    public function itemLists(){

        $items = itemStock::select('ItemId', 'ItemName', 'ItemPrice', 'ItemQuantity')
                ->where('ItemQuantity', '>', 0)
                ->get();

        return response()->json($items);
    }

    // TransactionController.php
    private function cleanMoney($value)
    {
        // Remove "Rp" and any non-breaking spaces
        $value = str_replace(['Rp', "\u{A0}", "\u{C2}\u{A0}"], '', $value);

        // Remove spaces
        $value = trim($value);

        // Remove thousand separators
        $value = str_replace('.', '', $value);

        // Remove decimal part (",00")
        $value = preg_replace('/\,\d+$/', '', $value);

        return (int) $value;
    }


    public function generateTransactionNumber()
    {
        $now = now();

        $transactionNumber = 'CF#' . 
            $now->format('Ymd') . 
            '#' . 
            $now->format('His') . 
            '#' . 
            rand(1000, 9999);

        return $transactionNumber;
    }

    public function store(Request $request)
    {
        $request->validate([
            'grandTotal' => 'required',
            'items' => 'required|array|min:1'
        ]);

        // dd($this->cleanMoney($request->grandTotal));

        $transactionNumber = $this->generateTransactionNumber();

        try {
        DB::transaction(function () use ($request, $transactionNumber) {

                // 1. Create transaction
                $transaction = Transaction::create([
                    'UserId' => auth()->id() ?? 1,
                    'TransactionNumber' => $transactionNumber,
                    'TotalAmount' => $this->cleanMoney($request->grandTotal),
                ]);

                // 2. Loop items
                foreach ($request->items as $item) {

                    $price = $this->cleanMoney($item['price']);
                    $qty   = (int)$item['quantity'];
                    $subtotal = $price * $qty;

                    // dd($transaction->TransactionId);

                    // Insert into pivot table
                    TransactionItem::create([
                        'TransactionId' => $transaction->TransactionId,
                        'ItemId' => $item['id'],
                        'Quantity' => $qty
                    ]);

                    // 3. Reduce item stock
                    ItemStock::where('ItemId', $item['id'])
                        ->decrement('ItemQuantity', $qty);
                }
            });

            return response()->json([
                'message' => 'Transaction completed successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Transaction failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getTransaction(){

        $transaction = transaction::select('TransactionId','TransactionNumber', 'TotalAmount')
                    ->get();

        return view('content.pos.transaction', [
            'title' => 'Transaction List',
            'pageTitle' => 'Point Of Sales',
            'pageSubTitle' => 'Transaction List',
            'transaction'=> $transaction
        ]);
    }

}
