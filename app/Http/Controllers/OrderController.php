<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Order;
use App\Models\Wallet;
use App\Models\WalletTransaction;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id'
        ]);

        try {

            DB::beginTransaction();

            $product = Product::findOrFail(
                $request->product_id
            );

            $wallet = Wallet::where(
                'user_id',
                $request->user_id
            )
            ->lockForUpdate()
            ->first();

            if ($wallet->balance < $product->price) {

                $order = Order::create([
                    'user_id' => $request->user_id,
                    'product_id' => $product->id,
                    'amount' => $product->price,
                    'status' => 'failed'
                ]);

                DB::commit();

                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient wallet balance',
                    'order' => $order
                ], 400);
            }

            $beforeBalance = $wallet->balance;

            $wallet->balance -= $product->price;

            $wallet->save();

            $order = Order::create([
                'user_id' => $request->user_id,
                'product_id' => $product->id,
                'amount' => $product->price,
                'status' => 'paid'
            ]);

            WalletTransaction::create([
                'user_id' => $request->user_id,
                'type' => 'order_payment',
                'amount' => -$product->price,
                'balance_before' => $beforeBalance,
                'balance_after' => $wallet->balance,
                'reference_type' => 'order',
                'reference_id' => $order->id
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order' => $order
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ],500);
        }
    }
}
