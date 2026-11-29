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
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,bank,e-wallet',
            'balance' => 'required|numeric|min:0',
        ]);

        $account = Account::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'type' => $request->type,
            'balance' => $request->balance,
        ]);

        return response()->json(['success' => true, 'account' => $account]);
    }

    public function update(Request $request, $id)
    {
        $account = Account::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,bank,e-wallet',
            'balance' => 'required|numeric|min:0',
        ]);

        $account->update($request->only(['name', 'type', 'balance']));

        return response()->json(['success' => true, 'account' => $account]);
    }

    public function destroy($id)
    {
        $account = Account::where('user_id', Auth::id())->findOrFail($id);
        $account->delete();

        return response()->json(['success' => true]);
    }
}
