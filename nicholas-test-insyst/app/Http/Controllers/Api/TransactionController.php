<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // POST /api/transactions
    public function store(StoreTransactionRequest $request)
    {
        $data = $request->validated();

        // Use transaction to ensure atomicity
        return DB::transaction(function () use ($data) {

            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($product->stock < $data['quantity']) {
                return response()->json([
                    'message' => 'Stok tidak mencukupi.',
                    'available_stock' => $product->stock,
                ], 422);
            }

            $totalPrice = $product->price * $data['quantity'];

            // Create transaction record
            $tx = Transaction::create([
                'product_id'  => $product->id,
                'quantity'    => $data['quantity'],
                'total_price' => $totalPrice,
            ]);

            // Kurangi stok
            $product->decrement('stock', $data['quantity']);

            // load product relation for resource
            $tx->load('product');

            return new TransactionResource($tx);
        });
    }

    // optional: list transactions
    public function index()
    {
        $txs = Transaction::with('product')->orderBy('id', 'desc')->paginate(15);
        return TransactionResource::collection($txs)->response();
    }

    public function show($id)
    {
        $tx = Transaction::with('product')->findOrFail($id);
        return new TransactionResource($tx);
    }
}
