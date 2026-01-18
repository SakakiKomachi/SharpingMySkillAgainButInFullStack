<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use DB;

class TransactionController extends Controller
{
    public function create()
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {

            $transaction = Transaction::create([
                'total_price' => 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price
                ]);

                $product->decrement('stock', $item['qty']);

                $total += $product->price * $item['qty'];
            }

            $transaction->update([
                'total_price' => $total
            ]);
        });

        return redirect()->route('transactions.print', 1);
    }

    public function print($id)
    {
        $transaction = Transaction::with('items.product')->findOrFail($id);
        return view('transactions.print', compact('transaction'));
    }
}

