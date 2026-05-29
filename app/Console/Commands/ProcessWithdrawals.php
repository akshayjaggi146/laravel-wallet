<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Withdrawal;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class ProcessWithdrawals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'withdrawals:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process pending withdrawals';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         $withdrawals = Withdrawal::where(
                'status',
                'pending'
            )->lockForUpdate()
        ->get();

    foreach ($withdrawals as $withdrawal)
    {
        try {

            DB::transaction(function () use ($withdrawal) {

                $wallet = Wallet::where(
                    'user_id',
                    $withdrawal->user_id
                )
                ->lockForUpdate()
                ->first();

                if (!$wallet) {

                    $withdrawal->update([
                        'status' => 'rejected'
                    ]);

                    return;
                }

                if ($wallet->balance < $withdrawal->amount) {

                    $withdrawal->update([
                        'status' => 'rejected'
                    ]);

                    return;
                }

                $beforeBalance = $wallet->balance;

                $wallet->balance -= $withdrawal->amount;

                $wallet->save();

                WalletTransaction::create([
                    'user_id' => $withdrawal->user_id,
                    'type' => 'withdrawal',
                    'amount' => -$withdrawal->amount,
                    'balance_before' => $beforeBalance,
                    'balance_after' => $wallet->balance,
                    'reference_type' => 'withdrawal',
                    'reference_id' => $withdrawal->id
                ]);

                $withdrawal->update([
                    'status' => 'processed',
                    'processed_at' => now()
                ]);
            });

        } catch (\Exception $e) {

            $this->error(
                "Withdrawal {$withdrawal->id} failed"
            );
        }
    }

    $this->info('Withdrawals processed successfully');
    }
}
