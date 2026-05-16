<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfExportController extends Controller
{
    public function export(Request $request)
    {
        $userId = Auth::id();
        $userName = Auth::user()->name;

        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        $transactions = Transaction::where('user_id', $userId)
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->orderBy('transaction_date', 'asc')
            ->get();

        $income = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        $monthName = \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y');

        $categoryExpenses = $transactions->where('type', 'expense')
            ->groupBy('category')
            ->map(function ($items, $key) {
                return [
                    'category' => $key ?: 'Umum',
                    'total' => $items->sum('amount'),
                    'count' => $items->count(),
                ];
            })->values();

        $pdf = Pdf::loadView('pdf.report', compact(
            'transactions', 'income', 'expense', 'balance',
            'monthName', 'userName', 'categoryExpenses', 'year', 'month'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download("Laporan-Keuangan-{$monthName}.pdf");
    }
}
