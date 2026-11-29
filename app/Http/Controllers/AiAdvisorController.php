<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAdvisorController extends Controller
{
    public function analyze(Request $request)
    {
        $userId = Auth::id();
        $now = Carbon::now();

        $thisMonthStart = $now->copy()->startOfMonth()->toDateString();
        $thisMonthEnd = $now->copy()->endOfMonth()->toDateString();
        $lastMonth = $now->copy()->subMonthNoOverflow();
        $lastMonthStart = $lastMonth->copy()->startOfMonth()->toDateString();
        $lastMonthEnd = $lastMonth->copy()->endOfMonth()->toDateString();

        // 1. Overall totals in 1 query
        $overall = Transaction::where('user_id', $userId)
            ->selectRaw("COUNT(*) as total_count")
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income")
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense")
            ->first();

        $totalCount = (int) ($overall->total_count ?? 0);
        $income = (int) ($overall->income ?? 0);
        $expense = (int) ($overall->expense ?? 0);
        $balance = $income - $expense;
        $savingsRate = $income > 0 ? round((($income - $expense) / $income) * 100, 1) : 0.0;

        // 2. This month vs last month in 1 query
        $periodTotals = Transaction::where('user_id', $userId)
            ->whereBetween('transaction_date', [$lastMonthStart, $thisMonthEnd])
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' AND transaction_date >= ? THEN amount ELSE 0 END), 0) as this_income", [$thisMonthStart])
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' AND transaction_date >= ? THEN amount ELSE 0 END), 0) as this_expense", [$thisMonthStart])
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' AND transaction_date <= ? THEN amount ELSE 0 END), 0) as last_income", [$lastMonthEnd])
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' AND transaction_date <= ? THEN amount ELSE 0 END), 0) as last_expense", [$lastMonthEnd])
            ->first();

        $thisMonthIncome = (int) ($periodTotals->this_income ?? 0);
        $thisMonthExpense = (int) ($periodTotals->this_expense ?? 0);
        $lastMonthIncome = (int) ($periodTotals->last_income ?? 0);
        $lastMonthExpense = (int) ($periodTotals->last_expense ?? 0);

        $expenseChangePct = $lastMonthExpense > 0
            ? round((($thisMonthExpense - $lastMonthExpense) / $lastMonthExpense) * 100, 1)
            : null;

        // 3. Daily burn rate & end-of-month projection
        $daysPassed = max(1, (int) $now->day);
        $daysInMonth = (int) $now->daysInMonth;
        $daysRemaining = max(0, $daysInMonth - $daysPassed);
        $dailyBurnRate = (int) round($thisMonthExpense / $daysPassed);
        $projectedMonthExpense = $dailyBurnRate * $daysInMonth;
        $projectedEndBalance = $balance - ($dailyBurnRate * $daysRemaining);

        // 4. Top expense categories (overall)
        $topCategories = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total, COUNT(*) as trx_count')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // 5. Biggest single expense this month
        $biggestExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$thisMonthStart, $thisMonthEnd])
            ->orderByDesc('amount')
            ->first(['title', 'category', 'amount', 'transaction_date']);

        // 6. Active budgets status (batch-aggregated)
        $budgetStatus = $this->evaluateBudgets($userId, (int) $now->year, (int) $now->month);

        // 7. Multi-factor Financial Health Score
        $health = $this->calculateHealthScore(
            $totalCount,
            $income,
            $expense,
            $balance,
            $savingsRate,
            $thisMonthExpense,
            $expenseChangePct,
            $budgetStatus
        );

        $topCatFirst = $topCategories->first();
        $metrics = [
            'total_transactions' => $totalCount,
            'health_score' => $health['score'],
            'health_label' => $health['label'],
            'health_color' => $health['color'],
            'savings_rate' => $savingsRate,
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
            'this_month_income' => $thisMonthIncome,
            'this_month_expense' => $thisMonthExpense,
            'last_month_income' => $lastMonthIncome,
            'last_month_expense' => $lastMonthExpense,
            'expense_change_pct' => $expenseChangePct,
            'daily_burn_rate' => $dailyBurnRate,
            'projected_month_expense' => $projectedMonthExpense,
            'projected_end_balance' => $projectedEndBalance,
            'days_remaining' => $daysRemaining,
            'budget_total' => $budgetStatus['total'],
            'over_budget_count' => count($budgetStatus['over']),
            'near_budget_count' => count($budgetStatus['near']),
            'top_category' => $topCatFirst ? [
                'name' => $topCatFirst->category ?: 'Umum',
                'total' => (int) $topCatFirst->total,
                'pct' => $expense > 0 ? round(($topCatFirst->total / $expense) * 100, 1) : 0,
            ] : null,
            'biggest_expense' => $biggestExpense ? [
                'title' => $biggestExpense->title,
                'category' => $biggestExpense->category ?: 'Umum',
                'amount' => (int) $biggestExpense->amount,
                'date' => $biggestExpense->transaction_date,
            ] : null,
        ];

        $apiKey = config('services.gemini.key', '');
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        if (empty($apiKey)) {
            return response()->json([
                'success' => true,
                'mode' => 'local',
                'model' => 'Smart Analyzer',
                'metrics' => $metrics,
                'response' => $this->buildSmartLocalAnalysis($metrics, $topCategories, $budgetStatus),
            ]);
        }

        // Recent transactions for AI context
        $recentTransactions = Transaction::where('user_id', $userId)
            ->latest('transaction_date')
            ->limit(10)
            ->get(['title', 'type', 'category', 'amount', 'transaction_date']);

        $prompt = $this->buildGeminiPrompt($metrics, $topCategories, $budgetStatus, $recentTransactions);

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])
                ->post($url, [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.65,
                        'maxOutputTokens' => 1200,
                    ],
                ]);

            if ($response->successful()) {
                $result = $response->json();
                $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if ($text) {
                    return response()->json([
                        'success' => true,
                        'mode' => 'gemini',
                        'model' => $model,
                        'metrics' => $metrics,
                        'response' => $text,
                    ]);
                }
            }

            $errorMsg = $response->clientError() || $response->serverError()
                ? ($response->json()['error']['message'] ?? 'HTTP ' . $response->status())
                : 'Unknown error';

            Log::warning('Gemini API error', [
                'status' => $response->status(),
                'model' => $model,
                'message' => $errorMsg,
            ]);

            return response()->json([
                'success' => true,
                'mode' => 'local',
                'model' => 'Smart Analyzer (Fallback)',
                'metrics' => $metrics,
                'response' => "⚠️ **Layanan AI sedang tidak tersedia (kode {$response->status()}).**\n\nMenampilkan analisis fallback:\n\n"
                    . $this->buildSmartLocalAnalysis($metrics, $topCategories, $budgetStatus),
            ]);
        } catch (\Exception $e) {
            Log::error('AI advisor request failed', [
                'exception' => $e,
            ]);

            return response()->json([
                'success' => true,
                'mode' => 'local',
                'model' => 'Smart Analyzer (Fallback)',
                'metrics' => $metrics,
                'response' => "⚠️ **Gagal menghubungi layanan AI.** Silakan coba lagi nanti.\n\n"
                    . $this->buildSmartLocalAnalysis($metrics, $topCategories, $budgetStatus),
            ]);
        }
    }

    private function evaluateBudgets(int $userId, int $year, int $month): array
    {
        $budgets = Budget::where('user_id', $userId)
            ->with('category')
            ->where('year', $year)
            ->where(function ($q) use ($month) {
                $q->where('period', 'yearly')
                    ->orWhere('month', $month);
            })
            ->get();

        if ($budgets->isEmpty()) {
            return ['total' => 0, 'over' => [], 'near' => [], 'safe' => []];
        }

        $monthlyByCat = [];
        $monthlyTotal = 0;
        if ($budgets->contains('period', 'monthly')) {
            $rows = Transaction::where('user_id', $userId)
                ->where('type', 'expense')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $month)
                ->selectRaw('category_id, SUM(amount) as total')
                ->groupBy('category_id')
                ->get();

            foreach ($rows as $row) {
                $val = (int) $row->total;
                $monthlyTotal += $val;
                if ($row->category_id !== null) {
                    $monthlyByCat[$row->category_id] = $val;
                }
            }
        }

        $yearlyByCat = [];
        $yearlyTotal = 0;
        if ($budgets->contains('period', 'yearly')) {
            $rows = Transaction::where('user_id', $userId)
                ->where('type', 'expense')
                ->whereYear('transaction_date', $year)
                ->selectRaw('category_id, SUM(amount) as total')
                ->groupBy('category_id')
                ->get();

            foreach ($rows as $row) {
                $val = (int) $row->total;
                $yearlyTotal += $val;
                if ($row->category_id !== null) {
                    $yearlyByCat[$row->category_id] = $val;
                }
            }
        }

        $over = [];
        $near = [];
        $safe = [];

        foreach ($budgets as $b) {
            $spent = ($b->period === 'monthly' && $b->month)
                ? ($b->category_id ? ($monthlyByCat[$b->category_id] ?? 0) : $monthlyTotal)
                : ($b->category_id ? ($yearlyByCat[$b->category_id] ?? 0) : $yearlyTotal);

            $pct = $b->amount > 0 ? round(($spent / $b->amount) * 100, 1) : 0;
            $item = [
                'name' => $b->category ? $b->category->name : 'Semua Kategori',
                'amount' => $b->amount,
                'spent' => $spent,
                'pct' => $pct,
            ];

            if ($pct > 100) {
                $over[] = $item;
            } elseif ($pct >= 80) {
                $near[] = $item;
            } else {
                $safe[] = $item;
            }
        }

        return [
            'total' => $budgets->count(),
            'over' => $over,
            'near' => $near,
            'safe' => $safe,
        ];
    }

    private function calculateHealthScore(
        int $totalCount,
        int $income,
        int $expense,
        int $balance,
        float $savingsRate,
        int $thisMonthExpense,
        ?float $expenseChangePct,
        array $budgetStatus
    ): array {
        if ($totalCount === 0) {
            return ['score' => 0, 'label' => 'Belum Ada Data', 'color' => 'slate'];
        }

        // 1. Savings rate score (0 - 40)
        $savingsScore = max(0, min(40, (int) round(($savingsRate / 30) * 40)));

        // 2. Balance buffer score (0 - 25)
        $refMonthly = $thisMonthExpense > 0 ? $thisMonthExpense : max(1, (int) round($expense / 3));
        if ($balance <= 0) {
            $bufferScore = 0;
        } elseif ($balance >= $refMonthly * 3) {
            $bufferScore = 25;
        } elseif ($balance >= $refMonthly) {
            $bufferScore = 18;
        } else {
            $bufferScore = 10;
        }

        // 3. Expense trend score (0 - 20)
        if ($expenseChangePct === null) {
            $trendScore = 14;
        } elseif ($expenseChangePct <= 0) {
            $trendScore = 20;
        } elseif ($expenseChangePct <= 15) {
            $trendScore = 14;
        } elseif ($expenseChangePct <= 35) {
            $trendScore = 8;
        } else {
            $trendScore = 3;
        }

        // 4. Budget discipline score (0 - 15)
        if ($budgetStatus['total'] === 0) {
            $budgetScore = 10;
        } elseif (count($budgetStatus['over']) > 0) {
            $budgetScore = 4;
        } elseif (count($budgetStatus['near']) > 0) {
            $budgetScore = 10;
        } else {
            $budgetScore = 15;
        }

        $score = max(0, min(100, $savingsScore + $bufferScore + $trendScore + $budgetScore));

        if ($score >= 80) {
            return ['score' => $score, 'label' => 'Sangat Sehat', 'color' => 'emerald'];
        }
        if ($score >= 60) {
            return ['score' => $score, 'label' => 'Sehat', 'color' => 'indigo'];
        }
        if ($score >= 40) {
            return ['score' => $score, 'label' => 'Perlu Perhatian', 'color' => 'amber'];
        }

        return ['score' => $score, 'label' => 'Kritis', 'color' => 'rose'];
    }

    private function buildGeminiPrompt(array $m, $topCategories, array $budgetStatus, $recentTransactions): string
    {
        $categoryBreakdown = $topCategories->map(function ($cat) use ($m) {
            $pct = $m['expense'] > 0 ? round(($cat->total / $m['expense']) * 100, 1) : 0;
            return ($cat->category ?: 'Umum') . ': Rp ' . number_format($cat->total, 0, ',', '.') . " ({$pct}%, {$cat->trx_count}x)";
        })->implode(', ') ?: 'Belum ada pengeluaran';

        $recentList = $recentTransactions->map(function ($trx) {
            return "{$trx->transaction_date} - {$trx->title} ({$trx->type}, " . ($trx->category ?: 'Umum') . '): Rp ' . number_format($trx->amount, 0, ',', '.');
        })->implode("\n") ?: 'Belum ada transaksi';

        $trendText = $m['expense_change_pct'] === null
            ? 'Belum ada data bulan lalu'
            : ($m['expense_change_pct'] > 0 ? "+{$m['expense_change_pct']}%" : "{$m['expense_change_pct']}%");

        $overList = collect($budgetStatus['over'])->map(fn ($b) => "{$b['name']} ({$b['pct']}%)")->implode(', ') ?: 'Tidak ada';
        $nearList = collect($budgetStatus['near'])->map(fn ($b) => "{$b['name']} ({$b['pct']}%)")->implode(', ') ?: 'Tidak ada';

        return "Kamu adalah AI Financial Advisor profesional. Analisis data keuangan berikut dan berikan saran personal dalam Bahasa Indonesia yang tajam, konkret, dan actionable (tanpa basa-basi).

RINGKASAN KEUANGAN USER:
- Skor Kesehatan Awal: {$m['health_score']}/100 ({$m['health_label']})
- Total Pendapatan: Rp " . number_format($m['income'], 0, ',', '.') . "
- Total Pengeluaran: Rp " . number_format($m['expense'], 0, ',', '.') . "
- Saldo Saat Ini: Rp " . number_format($m['balance'], 0, ',', '.') . "
- Savings Rate: {$m['savings_rate']}%
- Pengeluaran Bulan Ini: Rp " . number_format($m['this_month_expense'], 0, ',', '.') . " (vs Bulan Lalu: Rp " . number_format($m['last_month_expense'], 0, ',', '.') . ", perubahan {$trendText})
- Burn Rate Harian: Rp " . number_format($m['daily_burn_rate'], 0, ',', '.') . "/hari (proyeksi total bulan ini Rp " . number_format($m['projected_month_expense'], 0, ',', '.') . ")
- Proyeksi Saldo Akhir Bulan: Rp " . number_format($m['projected_end_balance'], 0, ',', '.') . "
- Top Kategori Pengeluaran: {$categoryBreakdown}
- Budget Over Limit: {$overList}
- Budget Hampir Penuh (>=80%): {$nearList}

TRANSAKSI TERAKHIR:
{$recentList}

Format jawaban dalam Markdown ringkas:
1. 📊 **FINANCIAL HEALTH SCORE** — konfirmasi/ulas kondisi kesehatan finansial user
2. 📈 **TREN & POLA PENGELUARAN** — soroti perubahan bulan ini, kategori paling boros, dan burn rate
3. ⚠️ **PERINGATAN PRIORITAS** — hal paling mendesak (budget jebol, saldo menipis, dll.)
4. 💡 **3 LANGKAH AKSI MINGGU INI** — saran konkret dengan nominal Rupiah berdasarkan data user

Jawab ringkas, gunakan emoji secukupnya, dan langsung ke poin penting.";
    }

    private function buildSmartLocalAnalysis(array $m, $topCategories, array $budgetStatus): string
    {
        if ($m['total_transactions'] === 0) {
            return "📊 **FINANCIAL HEALTH SCORE: 0/100 — Belum Ada Data**\n"
                . "Belum ada transaksi yang tercatat. Mulai catat pemasukan dan pengeluaran harianmu agar Smart Analyzer bisa membaca pola belanja, burn rate, dan proyeksi saldomu secara otomatis.\n\n"
                . "💡 **LANGKAH AWAL**\n"
                . "• Tambahkan rekening utama (Cash / Bank / E-Wallet) di panel kanan.\n"
                . "• Catat pemasukan & pengeluaran bulan ini minimal 5 transaksi.\n"
                . "• Buat batas anggaran bulanan untuk kategori pengeluaran terbesar.";
        }

        $rp = fn ($v) => 'Rp ' . number_format((int) $v, 0, ',', '.');

        // 1. Health summary
        $savingsNote = $m['savings_rate'] >= 30
            ? "Luar biasa! Savings rate kamu **{$m['savings_rate']}%** (jauh di atas target ideal 20%)."
            : ($m['savings_rate'] >= 20
                ? "Bagus! Savings rate kamu **{$m['savings_rate']}%**, sudah memenuhi standar sehat minimal 20%."
                : ($m['savings_rate'] > 0
                    ? "Savings rate kamu baru **{$m['savings_rate']}%** (target sehat minimal 20%)."
                    : "Pengeluaranmu melebihi pemasukan (savings rate **{$m['savings_rate']}%**). Perlu penyesuaian segera."));

        // 2. Trend & Burn Rate
        if ($m['expense_change_pct'] === null) {
            $trendLine = "• Pengeluaran bulan ini tercatat **{$rp($m['this_month_expense'])}** (belum ada pembanding bulan lalu).";
        } elseif ($m['expense_change_pct'] < 0) {
            $abs = abs($m['expense_change_pct']);
            $trendLine = "• Pengeluaran bulan ini **turun {$abs}%** dibanding bulan lalu ({$rp($m['this_month_expense'])} vs {$rp($m['last_month_expense'])}). Pertahankan!";
        } elseif ($m['expense_change_pct'] > 0) {
            $trendLine = "• Pengeluaran bulan ini **naik {$m['expense_change_pct']}%** dibanding bulan lalu ({$rp($m['this_month_expense'])} vs {$rp($m['last_month_expense'])}).";
        } else {
            $trendLine = "• Pengeluaran bulan ini stabil sama seperti bulan lalu ({$rp($m['this_month_expense'])}).";
        }

        $burnLine = "• Rata-rata pengeluaran harian (**burn rate**): **{$rp($m['daily_burn_rate'])}/hari**. Jika pola ini berlanjut, estimasi total pengeluaran bulan ini sekitar **{$rp($m['projected_month_expense'])}** dengan proyeksi saldo akhir bulan **{$rp($m['projected_end_balance'])}**.";

        $topCatLines = $topCategories->take(3)->map(function ($c) use ($m, $rp) {
            $pct = $m['expense'] > 0 ? round(($c->total / $m['expense']) * 100, 1) : 0;
            return "• **" . ($c->category ?: 'Umum') . "**: {$rp($c->total)} ({$pct}% dari total pengeluaran, {$c->trx_count} transaksi)";
        })->implode("\n");

        if ($topCatLines === '') {
            $topCatLines = "• Belum ada pengeluaran yang tercatat.";
        }

        // 3. Warnings
        $warnings = [];
        foreach ($budgetStatus['over'] as $b) {
            $warnings[] = "• Anggaran **{$b['name']}** sudah **melebihi batas ({$b['pct']}%)** — terpakai {$rp($b['spent'])} dari {$rp($b['amount'])}.";
        }
        foreach ($budgetStatus['near'] as $b) {
            $warnings[] = "• Anggaran **{$b['name']}** hampir penuh (**{$b['pct']}%**) — sisa {$rp(max(0, $b['amount'] - $b['spent']))}.";
        }
        if ($m['projected_end_balance'] < 0) {
            $warnings[] = "• Dengan burn rate saat ini, saldo akhir bulan diproyeksikan **minus ({$rp($m['projected_end_balance'])})**. Rem pengeluaran harian di bawah {$rp(max(0, $m['days_remaining'] > 0 ? $m['balance'] / $m['days_remaining'] : 0))}/hari.";
        }
        if ($m['biggest_expense']) {
            $be = $m['biggest_expense'];
            $warnings[] = "• Pengeluaran tunggal terbesar bulan ini: **{$be['title']}** ({$be['category']}) sebesar **{$rp($be['amount'])}** pada {$be['date']}.";
        }
        if (empty($warnings)) {
            $warnings[] = "• Tidak ada anomali kritis bulan ini. Pastikan dana darurat minimal 3–6x pengeluaran bulanan tetap terjaga.";
        }

        // 4. Concrete Action Plan
        $actions = [];
        if ($m['top_category']) {
            $cut15 = (int) round($m['top_category']['total'] * 0.15);
            $actions[] = "1. Pangkas kategori terbesar (**{$m['top_category']['name']}**) sebesar 15% untuk menghemat sekitar **{$rp($cut15)}**.";
        } else {
            $actions[] = "1. Kelompokkan setiap pengeluaran ke kategori yang jelas supaya mudah dievaluasi.";
        }

        if ($m['income'] > 0) {
            $targetSave = (int) round($m['income'] * 0.2);
            $actions[] = "2. Alokasikan target tabungan/investasi minimal **{$rp($targetSave)}** (20% dari pendapatan) di awal bulan.";
        } else {
            $actions[] = "2. Catat seluruh sumber pemasukan agar rasio tabungan bisa dihitung akurat.";
        }

        if ($budgetStatus['total'] === 0) {
            $actions[] = "3. Buat minimal 2 **Anggaran Bulanan** di panel atas untuk mengunci pengeluaran kategori paling boros.";
        } elseif (count($budgetStatus['over']) > 0) {
            $actions[] = "3. Hentikan dulu belanja non-esensial di kategori yang sudah over-budget sampai akhir bulan.";
        } else {
            $safeDaily = $m['days_remaining'] > 0 && $m['balance'] > 0
                ? (int) floor(($m['balance'] * 0.2) / $m['days_remaining'])
                : $m['daily_burn_rate'];
            $actions[] = "3. Jaga ritme belanja harian tetap terkendali (target aman sekitar **{$rp(min($m['daily_burn_rate'], max(10000, $safeDaily)))}/hari** untuk sisa {$m['days_remaining']} hari bulan ini).";
        }

        return "📊 **FINANCIAL HEALTH SCORE: {$m['health_score']}/100 — {$m['health_label']}**\n"
            . "{$savingsNote}\n\n"
            . "📈 **TREN & POLA PENGELUARAN**\n"
            . "{$trendLine}\n"
            . "{$burnLine}\n"
            . "{$topCatLines}\n\n"
            . "⚠️ **PERINGATAN PRIORITAS**\n"
            . implode("\n", $warnings) . "\n\n"
            . "💡 **LANGKAH AKSI REKOMENDASI**\n"
            . implode("\n", $actions);
    }
}
