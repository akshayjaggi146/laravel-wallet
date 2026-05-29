<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\Wallet;

class WithdrawalController extends Controller
{
    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        return DB::transaction(function () use ($request) {

            $wallet = Wallet::where(
                'user_id',
                $request->user_id
            )
            ->lockForUpdate()
            ->first();

            $pendingWithdrawalAmount = Withdrawal::where(
                'user_id',
                $request->user_id
            )
            ->where('status', 'pending')
            ->sum('amount');

            $availableBalance =
                $wallet->balance -
                $pendingWithdrawalAmount;

            if ($availableBalance < $request->amount) {

                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient available balance'
                ], 400);
            }

            $withdrawal = Withdrawal::create([
                'user_id' => $request->user_id,
                'amount' => $request->amount,
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal request submitted',
                'data' => $withdrawal
            ]);
        });
    }
    public function index()
    {
        return Withdrawal::latest()->get();
    }
    public function transactionLogs($userId)
    {
        $transactions = WalletTransaction::where(
            'user_id',
            $userId
        )
        ->orderBy('id', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }
}
