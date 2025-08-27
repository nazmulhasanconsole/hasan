<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Investment;
use App\Models\Transaction;
use Carbon\Carbon;

class CreditDailyProfits extends Command
{
    protected $signature = 'profits:credit-daily';
    protected $description = 'Credit daily profits to active investments, skipping schema/investment closed weekdays';

    public function handle(): int
    {
        $todayKey = strtolower(Carbon::now()->format('D')); // mon,tue,...
        $map = [
            'sun'=>'sun','mon'=>'mon','tue'=>'tue','wed'=>'wed','thu'=>'thu','fri'=>'fri','sat'=>'sat'
        ];
        $today = $map[$todayKey] ?? null;
        if (!$today) return self::SUCCESS;

        Investment::with('schema','user')
            ->where('status','active')
            ->chunkById(500, function($investments) use ($today) {
                foreach ($investments as $inv) {
                    $schemaClosed = collect($inv->schema->closed_weekdays ?? [])->contains($today);
                    $userClosed = collect($inv->closed_weekdays ?? [])->contains($today);
                    if ($schemaClosed || $userClosed) {
                        continue; // skip profit today
                    }
                    // Determine daily rate: prefer daily_profit_rate; fallback to profit_percentage if present
                    $rate = (float)($inv->schema->daily_profit_rate ?? 0);
                    if ($rate <= 0 && isset($inv->schema->profit_percentage)) {
                        $rate = (float) $inv->schema->profit_percentage;
                    }
                    if ($rate <= 0) continue;
                    $amount = round($inv->amount * ($rate/100), 8);
                    if ($amount <= 0) continue;
                    // Credit to user's profit wallet
                    $inv->user->increment('profit_wallet', $amount);
                    // Update investment aggregates if columns exist
                    try {
                        $inv->increment('profit_earned', $amount);
                        $inv->increment('total_profit', $amount);
                        $inv->increment('profit_count');
                    } catch (\Throwable $e) {
                        // ignore if columns differ in this install
                    }
                    Transaction::create([
                        'trx_id' => 'PRF' . time() . rand(1000,9999),
                        'user_id' => $inv->user_id,
                        'type' => 'profit',
                        'amount' => $amount,
                        'net_amount' => $amount,
                        'description' => 'Daily profit for investment #'.$inv->id,
                        'status' => 'completed',
                        'metadata' => json_encode(['investment_id'=>$inv->id,'schema_id'=>$inv->schema_id])
                    ]);
                }
            });
        $this->info('Daily profits credited (skipping closed weekdays).');
        return self::SUCCESS;
    }
}


