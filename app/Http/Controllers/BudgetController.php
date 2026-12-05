<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index()
    {
        $month = request('month', date('m'));
        $year = request('year', date('Y'));

        $budgets = Budget::where('user_id', Auth::id())
            ->with('category')
            ->where('year', $year)
            ->when(request('month'), function ($q) use ($month) {
                $q->where(function ($q) use ($month) {
                    $q->where('period', 'yearly')
                      ->orWhere('month', $month);
                });
            })
            ->get()
            ->map(function ($budget) {
                $cat = $budget->category;
                $spent = $budget->spent;
                $percentage = $budget->amount > 0 ? round(($spent / $budget->amount) * 100, 1) : 0;

                return [
                    'id' => $budget->id,
                    'category_id' => $cat ? $cat->id : null,
                    'category_name' => $cat ? $cat->name : 'All Categories',
                    'category_color' => $cat ? $cat->color : '#6366f1',
                    'amount' => $budget->amount,
                    'spent' => $spent,
                    'percentage' => $percentage,
                    'period' => $budget->period,
                    'month' => $budget->month,
                    'year' => $budget->year,
                    'remaining' => $budget->amount - $spent,
                ];
            });

        return response()->json(['budgets' => $budgets]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', Auth::id()),
            ],
            'amount' => 'required|integer|min:0|max:999999999999999',
            'period' => 'required|in:monthly,yearly',
            'month' => 'nullable|integer|between:1,12',
            'year' => 'required|integer|min:2020',
        ], [
            'amount.integer' => 'Batas anggaran harus berupa angka bulat.',
            'amount.min' => 'Batas anggaran tidak boleh negatif.',
            'amount.max' => 'Batas anggaran maksimal Rp 999.999.999.999.999 (15 digit).',
        ]);

        $budget = Budget::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'] ?? null,
            'amount' => (int) $validated['amount'],
            'period' => $validated['period'],
            'month' => $validated['period'] === 'monthly' ? ($validated['month'] ?? date('m')) : null,
            'year' => $validated['year'],
        ]);

        return response()->json(['success' => true, 'budget' => $budget->load('category')]);
    }

    public function update(Request $request, $id)
    {
        $budget = Budget::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', Auth::id()),
            ],
            'amount' => 'required|integer|min:0|max:999999999999999',
            'period' => 'required|in:monthly,yearly',
            'month' => 'nullable|integer|between:1,12',
            'year' => 'required|integer|min:2020',
        ], [
            'amount.integer' => 'Batas anggaran harus berupa angka bulat.',
            'amount.min' => 'Batas anggaran tidak boleh negatif.',
            'amount.max' => 'Batas anggaran maksimal Rp 999.999.999.999.999 (15 digit).',
        ]);

        $budget->update([
            'category_id' => $validated['category_id'] ?? null,
            'amount' => (int) $validated['amount'],
            'period' => $validated['period'],
            'month' => $validated['period'] === 'monthly' ? ($validated['month'] ?? date('m')) : null,
            'year' => $validated['year'],
        ]);

        return response()->json(['success' => true, 'budget' => $budget->load('category')]);
    }

    public function destroy($id)
    {
        $budget = Budget::where('user_id', Auth::id())->findOrFail($id);
        $budget->delete();

        return response()->json(['success' => true]);
    }
}
