<?php

namespace App\Http\Controllers;

use App\Models\RecurringTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RecurringTransactionController extends Controller
{
    public function index()
    {
        $recurring = RecurringTransaction::where('user_id', Auth::id())
            ->with('account:id,name')
            ->orderBy('next_date')
            ->get();

        return response()->json(['recurring_transactions' => $recurring]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => [
                'nullable',
                Rule::exists('accounts', 'id')->where('user_id', Auth::id()),
            ],
            'title' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string|max:255',
            'amount' => 'required|integer|min:0|max:999999999999999',
            'frequency' => 'required|in:daily,weekly,monthly,yearly',
            'interval_value' => 'required|integer|min:1',
            'next_date' => 'required|date',
            'ends_at' => 'nullable|date|after:next_date',
        ], [
            'amount.integer' => 'Jumlah harus berupa angka bulat.',
            'amount.min' => 'Jumlah tidak boleh negatif.',
            'amount.max' => 'Jumlah maksimal adalah Rp 999.999.999.999.999 (15 digit).',
        ]);

        $recurring = RecurringTransaction::create(array_merge($validated, [
            'user_id' => Auth::id(),
        ]));

        return response()->json(['success' => true, 'recurring_transaction' => $recurring->load('account:id,name')]);
    }

    public function update(Request $request, $id)
    {
        $recurring = RecurringTransaction::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'account_id' => [
                'nullable',
                Rule::exists('accounts', 'id')->where('user_id', Auth::id()),
            ],
            'title' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string|max:255',
            'amount' => 'required|integer|min:0|max:999999999999999',
            'frequency' => 'required|in:daily,weekly,monthly,yearly',
            'interval_value' => 'required|integer|min:1',
            'next_date' => 'required|date',
            'ends_at' => 'nullable|date|after:next_date',
            'active' => 'boolean',
        ], [
            'amount.integer' => 'Jumlah harus berupa angka bulat.',
            'amount.min' => 'Jumlah tidak boleh negatif.',
            'amount.max' => 'Jumlah maksimal adalah Rp 999.999.999.999.999 (15 digit).',
        ]);

        $recurring->update($validated);

        return response()->json(['success' => true, 'recurring_transaction' => $recurring->load('account:id,name')]);
    }

    public function destroy($id)
    {
        $recurring = RecurringTransaction::where('user_id', Auth::id())->findOrFail($id);
        $recurring->delete();

        return response()->json(['success' => true]);
    }
}
