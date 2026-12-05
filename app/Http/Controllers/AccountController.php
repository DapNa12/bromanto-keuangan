<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::where('user_id', Auth::id())
            ->withCount('transactions')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return response()->json(['accounts' => $accounts]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,bank,e-wallet',
            'balance' => 'required|integer|min:0|max:999999999999999',
        ], [
            'balance.integer' => 'Saldo harus berupa angka bulat.',
            'balance.min' => 'Saldo tidak boleh negatif.',
            'balance.max' => 'Saldo maksimal adalah Rp 999.999.999.999.999 (15 digit).',
        ]);

        $account = Account::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'balance' => (int) $validated['balance'],
        ]);

        return response()->json(['success' => true, 'account' => $account]);
    }

    public function update(Request $request, $id)
    {
        $account = Account::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,bank,e-wallet',
            'balance' => 'required|integer|min:0|max:999999999999999',
        ], [
            'balance.integer' => 'Saldo harus berupa angka bulat.',
            'balance.min' => 'Saldo tidak boleh negatif.',
            'balance.max' => 'Saldo maksimal adalah Rp 999.999.999.999.999 (15 digit).',
        ]);

        $account->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'balance' => (int) $validated['balance'],
        ]);

        return response()->json(['success' => true, 'account' => $account]);
    }

    public function destroy($id)
    {
        $account = Account::where('user_id', Auth::id())->findOrFail($id);
        $account->delete();

        return response()->json(['success' => true]);
    }
}
