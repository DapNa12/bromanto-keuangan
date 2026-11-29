<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\Category;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProcessRecurringTransactions extends Command
{
    protected $signature = 'recurring:process';
    protected $description = 'Generate transactions from recurring schedules';

    /**
     * Safety cap so a misconfigured schedule can never loop indefinitely.
     */
    private const MAX_CATCH_UP = 366;

    public function handle()
    {
        $today = Carbon::today();

        $recurrings = RecurringTransaction::where('active', true)
            ->where('next_date', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('ends_at')
                  ->orWhere('ends_at', '>=', $today);
            })
            ->get();

        $count = 0;

        foreach ($recurrings as $recurring) {
            $categoryId = $recurring->category
                ? Category::where('user_id', $recurring->user_id)
                    ->where('name', $recurring->category)
                    ->value('id')
                : null;

            DB::transaction(function () use ($recurring, $today, $categoryId, &$count) {
                $nextDate = Carbon::parse($recurring->next_date);
                $iterations = 0;

                // Catch up on every due occurrence, not just the latest one.
                while ($nextDate->lessThanOrEqualTo($today) && $iterations < self::MAX_CATCH_UP) {
                    if ($recurring->ends_at && $nextDate->greaterThan(Carbon::parse($recurring->ends_at))) {
                        break;
                    }

                    Transaction::create([
                        'user_id' => $recurring->user_id,
                        'account_id' => $recurring->account_id,
                        'category_id' => $categoryId,
                        'title' => $recurring->title,
                        'type' => $recurring->type,
                        'category' => $recurring->category,
                        'amount' => $recurring->amount,
                        'transaction_date' => $nextDate->toDateString(),
                    ]);

                    if ($recurring->account_id) {
                        $account = Account::where('user_id', $recurring->user_id)
                            ->lockForUpdate()
                            ->find($recurring->account_id);
                        if ($account) {
                            $sign = $recurring->type === 'income' ? 1 : -1;
                            $account->increment('balance', $sign * $recurring->amount);
                        }
                    }

                    $nextDate = $this->advance($nextDate, $recurring->frequency, (int) $recurring->interval_value);
                    $count++;
                    $iterations++;
                }

                $recurring->update(['next_date' => $nextDate->toDateString()]);
            });
        }

        $this->info("Processed {$count} recurring transactions.");

        return Command::SUCCESS;
    }

    private function advance(Carbon $date, string $frequency, int $interval): Carbon
    {
        $interval = max(1, $interval);

        switch ($frequency) {
            case 'daily':
                return $date->copy()->addDays($interval);
            case 'weekly':
                return $date->copy()->addWeeks($interval);
            case 'monthly':
                return $date->copy()->addMonths($interval);
            case 'yearly':
                return $date->copy()->addYears($interval);
            default:
                return $date->copy()->addMonths($interval);
        }
    }
}
