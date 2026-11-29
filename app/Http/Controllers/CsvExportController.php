<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CsvExportController extends Controller
{
    public function export(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id());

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

        $transactions = $query->orderBy('transaction_date', 'desc')->get();

        $filename = 'transactions-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $columns = ['Date', 'Title', 'Type', 'Category', 'Amount'];

        $callback = function () use ($transactions, $columns) {
            $file = fopen('php://output', 'w');

            // Prepend UTF-8 BOM so Excel reads accented characters correctly.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, $columns);

            foreach ($transactions as $trx) {
                fputcsv($file, [
                    $trx->transaction_date,
                    $this->sanitizeCell($trx->title),
                    ucfirst($trx->type),
                    $this->sanitizeCell($trx->category ?? 'General'),
                    $trx->type === 'income' ? $trx->amount : -$trx->amount,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function sanitizeCell($value)
    {
        $value = (string) $value;

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
