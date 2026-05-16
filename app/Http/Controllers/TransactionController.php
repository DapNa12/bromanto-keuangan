<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function dashboard()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->latest()
            ->get();

        $income = Transaction::where('user_id', Auth::id())
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::where('user_id', Auth::id())
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $income - $expense;

        // Chart Data
        $chartTransactions = Transaction::where('user_id', Auth::id())
            ->whereYear('transaction_date', date('Y'))
            ->get();

        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $chartIncome = array_fill(0, 12, 0);
        $chartExpense = array_fill(0, 12, 0);

        foreach ($chartTransactions as $trx) {
            $monthIndex = (int)date('n', strtotime($trx->transaction_date)) - 1;
            if ($trx->type == 'income') {
                $chartIncome[$monthIndex] += $trx->amount;
            } else {
                $chartExpense[$monthIndex] += $trx->amount;
            }
        }

        return view('dashboard', compact(
            'transactions',
            'income',
            'expense',
            'balance',
            'chartLabels',
            'chartIncome',
            'chartExpense'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric',
            'transaction_date' => 'required|date'
        ]);

        Transaction::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'type' => $request->type,
            'category' => $request->category,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->back()->with('success', 'Transaction added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric',
            'transaction_date' => 'required|date'
        ]);

        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);
        
        $transaction->update([
            'title' => $request->title,
            'type' => $request->type,
            'category' => $request->category,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->back()->with('success', 'Transaction updated successfully!');
    }

    public function destroy($id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);
        $transaction->delete();

        return redirect()->back()->with('success', 'Transaction deleted successfully!');
    }
}