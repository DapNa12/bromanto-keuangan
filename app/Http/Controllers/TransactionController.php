<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Account;
use App\Models\Budget;
use App\Models\Category;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function dashboard(Request $request)
    {
        $userId = Auth::id();
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');

        $query = Transaction::where('user_id', $userId);

        if ($request->filled('from')) {
            $query->whereDate('transaction_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('transaction_date', '<=', $request->to);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
            });
        }

        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Single query for total income and expense
        $totals = Transaction::where('user_id', $userId)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income")
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense")
            ->first();

        $income = (int) ($totals->income ?? 0);
        $expense = (int) ($totals->expense ?? 0);
        $balance = $income - $expense;

        // Chart Data aggregated in SQL instead of loading all yearly rows into PHP
        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "CAST(strftime('%m', transaction_date) AS INTEGER)"
            : ($driver === 'pgsql' ? 'EXTRACT(MONTH FROM transaction_date)::int' : 'MONTH(transaction_date)');

        $chartRows = Transaction::where('user_id', $userId)
            ->whereYear('transaction_date', $currentYear)
            ->selectRaw("{$monthExpr} as month_num, type, SUM(amount) as total")
            ->groupBy(DB::raw($monthExpr), 'type')
            ->get();

        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $chartIncome = array_fill(0, 12, 0);
        $chartExpense = array_fill(0, 12, 0);

        foreach ($chartRows as $row) {
            $monthIndex = (int) $row->month_num - 1;
            if ($monthIndex >= 0 && $monthIndex < 12) {
                if ($row->type === 'income') {
                    $chartIncome[$monthIndex] = (int) $row->total;
                } else {
                    $chartExpense[$monthIndex] = (int) $row->total;
                }
            }
        }

        // Pie Chart Data (per category for current month)
        $pieTransactions = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $pieLabels = $pieTransactions->pluck('category')->map(function ($c) { return $c ?? 'Umum'; });
        $pieData = $pieTransactions->pluck('total');

        // Managed categories (with color & type) + distinct transaction categories for dropdowns
        $managedCategories = Category::where('user_id', $userId)
            ->orderBy('name')
            ->get();

        $categories = Transaction::where('user_id', $userId)
            ->whereNotNull('category')
            ->selectRaw('DISTINCT category')
            ->pluck('category')
            ->merge($managedCategories->pluck('name'))
            ->unique()
            ->sort()
            ->values();

        // Accounts for dropdown
        $accounts = Account::where('user_id', $userId)
            ->orderBy('name')
            ->get();

        // Budgets for display (batch-aggregated to prevent N+1 queries)
        $rawBudgets = Budget::where('user_id', $userId)
            ->with('category')
            ->where('year', $currentYear)
            ->where(function ($q) use ($currentMonth) {
                $q->where('period', 'yearly')
                  ->orWhere('month', $currentMonth);
            })
            ->get();

        $monthlyByCategory = [];
        $monthlyTotal = 0;
        $yearlyByCategory = [];
        $yearlyTotal = 0;

        if ($rawBudgets->isNotEmpty()) {
            if ($rawBudgets->contains('period', 'monthly')) {
                $monthlyRows = Transaction::where('user_id', $userId)
                    ->where('type', 'expense')
                    ->whereYear('transaction_date', $currentYear)
                    ->whereMonth('transaction_date', $currentMonth)
                    ->selectRaw('category_id, SUM(amount) as total')
                    ->groupBy('category_id')
                    ->get();

                foreach ($monthlyRows as $row) {
                    $val = (int) $row->total;
                    $monthlyTotal += $val;
                    if ($row->category_id !== null) {
                        $monthlyByCategory[$row->category_id] = $val;
                    }
                }
            }

            if ($rawBudgets->contains('period', 'yearly')) {
                $yearlyRows = Transaction::where('user_id', $userId)
                    ->where('type', 'expense')
                    ->whereYear('transaction_date', $currentYear)
                    ->selectRaw('category_id, SUM(amount) as total')
                    ->groupBy('category_id')
                    ->get();

                foreach ($yearlyRows as $row) {
                    $val = (int) $row->total;
                    $yearlyTotal += $val;
                    if ($row->category_id !== null) {
                        $yearlyByCategory[$row->category_id] = $val;
                    }
                }
            }
        }

        $budgets = $rawBudgets->map(function ($budget) use ($monthlyByCategory, $monthlyTotal, $yearlyByCategory, $yearlyTotal) {
            $cat = $budget->category;
            if ($budget->period === 'monthly' && $budget->month) {
                $spent = $budget->category_id
                    ? ($monthlyByCategory[$budget->category_id] ?? 0)
                    : $monthlyTotal;
            } else {
                $spent = $budget->category_id
                    ? ($yearlyByCategory[$budget->category_id] ?? 0)
                    : $yearlyTotal;
            }

            $percentage = $budget->amount > 0 ? round(($spent / $budget->amount) * 100, 1) : 0;

            return [
                'id' => $budget->id,
                'category_name' => $cat ? $cat->name : 'All Categories',
                'category_color' => $cat ? $cat->color : '#6366f1',
                'amount' => $budget->amount,
                'spent' => $spent,
                'percentage' => $percentage,
                'remaining' => $budget->amount - $spent,
            ];
        });

        // Recurring transactions loaded server-side to avoid an extra initial fetch
        $recurringTransactions = RecurringTransaction::where('user_id', $userId)
            ->with('account:id,name')
            ->orderBy('next_date')
            ->get();
        $recurringCount = $recurringTransactions->where('active', true)->count();
        $aiMode = !empty(config('services.gemini.key')) ? 'gemini' : 'local';

        return view('dashboard', compact(
            'transactions',
            'income',
            'expense',
            'balance',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'pieLabels',
            'pieData',
            'categories',
            'managedCategories',
            'accounts',
            'budgets',
            'recurringTransactions',
            'recurringCount',
            'aiMode'
        ));
    }

    public function store(StoreTransactionRequest $request)
    {
        $amount = (int) $request->input('amount');
        $categoryId = $this->resolveCategoryId($request);

        DB::transaction(function () use ($request, $amount, $categoryId) {
            Transaction::create([
                'user_id' => Auth::id(),
                'account_id' => $request->account_id,
                'category_id' => $categoryId,
                'title' => $request->title,
                'type' => $request->type,
                'category' => $request->category,
                'amount' => $amount,
                'transaction_date' => $request->transaction_date,
            ]);

            if ($request->filled('account_id')) {
                $account = Account::where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->find($request->account_id);
                if ($account) {
                    $sign = $request->type === 'income' ? 1 : -1;
                    $account->increment('balance', $sign * $amount);
                }
            }
        });

        $msg = $request->type === 'income'
            ? 'Pemasukan berhasil ditambahkan!'
            : 'Pengeluaran berhasil dicatat!';

        return redirect()->back()->with('success', $msg);
    }

    public function update(StoreTransactionRequest $request, $id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);
        $amount = (int) $request->input('amount');
        $oldType = $transaction->type;
        $oldAmount = $transaction->amount;
        $oldAccountId = $transaction->account_id;
        $categoryId = $this->resolveCategoryId($request);

        DB::transaction(function () use ($request, $transaction, $amount, $categoryId, $oldType, $oldAmount, $oldAccountId) {
            $transaction->update([
                'account_id' => $request->account_id,
                'category_id' => $categoryId,
                'title' => $request->title,
                'type' => $request->type,
                'category' => $request->category,
                'amount' => $amount,
                'transaction_date' => $request->transaction_date,
            ]);

            // Reverse old account balance
            if ($oldAccountId) {
                $oldAccount = Account::where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->find($oldAccountId);
                if ($oldAccount) {
                    $oldSign = $oldType === 'income' ? -1 : 1;
                    $oldAccount->increment('balance', $oldSign * $oldAmount);
                }
            }

            // Apply new account balance
            if ($request->filled('account_id')) {
                $account = Account::where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->find($request->account_id);
                if ($account) {
                    $sign = $request->type === 'income' ? 1 : -1;
                    $account->increment('balance', $sign * $amount);
                }
            }
        });

        return redirect()->back()->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);

        DB::transaction(function () use ($transaction) {
            // Reverse account balance
            if ($transaction->account_id) {
                $account = Account::where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->find($transaction->account_id);
                if ($account) {
                    $sign = $transaction->type === 'income' ? -1 : 1;
                    $account->increment('balance', $sign * $transaction->amount);
                }
            }

            $transaction->delete();
        });

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }

    private function resolveCategoryId(Request $request)
    {
        if ($request->filled('category_id')) {
            return (int) $request->input('category_id');
        }

        if ($request->filled('category')) {
            $category = Category::where('user_id', Auth::id())
                ->where('name', $request->category)
                ->first();

            if ($category) {
                return $category->id;
            }
        }

        return null;
    }
}
