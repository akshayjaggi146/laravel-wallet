<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use App\Models\WalletTransaction;

class WalletController extends Controller
{
    public function balance($userId)
    {
        $wallet = Wallet::where('user_id',$userId)->first();

        if(!$wallet){
            return response()->json([
                'success'=>false,
                'message'=>'Wallet not found'
            ],404);
        }

        return response()->json([
            'success'=>true,
            'balance'=>$wallet->balance
        ]);
    }

    public function addMoney(Request $request)
    {
        $request->validate([
            'user_id'=>'required|exists:users,id',
            'amount'=>'required|numeric|min:1'
        ]);

        DB::transaction(function() use ($request){

            $wallet = Wallet::where(
                'user_id',
                $request->user_id
            )
            ->lockForUpdate()
            ->first();

            $beforeBalance = $wallet->balance;

            $wallet->balance += $request->amount;

            $wallet->save();

            WalletTransaction::create([
                'user_id'=>$request->user_id,
                'type'=>'topup',
                'amount'=>$request->amount,
                'balance_before'=>$beforeBalance,
                'balance_after'=>$wallet->balance,
                'reference_type'=>null,
                'reference_id'=>null
            ]);
        });

        return response()->json([
            'success'=>true,
            'message'=>'Money added successfully'
        ]);
    }
}
