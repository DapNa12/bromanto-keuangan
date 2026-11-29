<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Budget;
use App\Models\Category;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DataResetController extends Controller
{
    public function reset(Request $request)
    {
        $validated = $request->validate([
            'confirm_text' => ['required', 'string', 'in:RESET'],
            'scopes' => ['required', 'array', 'min:1'],
            'scopes.*' => ['string', 'in:transactions,zero_balances,budgets,recurring,accounts,categories'],
        ], [
            'confirm_text.in' => 'Ketik RESET (huruf besar) untuk mengonfirmasi penghapusan.',
            'scopes.required' => 'Pilih minimal satu data yang ingin di-reset.',
            'scopes.min' => 'Pilih minimal satu data yang ingin di-reset.',
        ]);

        $userId = Auth::id();
        $scopes = array_unique($validated['scopes']);

        DB::transaction(function () use ($userId, $scopes) {
            if (in_array('transactions', $scopes, true)) {
                Transaction::where('user_id', $userId)->delete();
            }

            if (in_array('budgets', $scopes, true)) {
                Budget::where('user_id', $userId)->delete();
            }

            if (in_array('recurring', $scopes, true)) {
                RecurringTransaction::where('user_id', $userId)->delete();
            }

            if (in_array('accounts', $scopes, true)) {
                Account::where('user_id', $userId)->delete();
            } elseif (in_array('zero_balances', $scopes, true)) {
                Account::where('user_id', $userId)->update(['balance' => 0]);
            }

            if (in_array('categories', $scopes, true)) {
                Category::where('user_id', $userId)->delete();
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data terpilih berhasil di-reset!',
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Data terpilih berhasil di-reset!');
    }
}
