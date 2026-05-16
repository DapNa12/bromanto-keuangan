<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class AiAdvisorController extends Controller
{
    public function analyze(Request $request)
    {
        $userId = Auth::id();

        $income = Transaction::where('user_id', $userId)->where('type', 'income')->sum('amount');
        $expense = Transaction::where('user_id', $userId)->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        $topCategories = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $recentTransactions = Transaction::where('user_id', $userId)
            ->latest('transaction_date')
            ->limit(10)
            ->get(['title', 'type', 'category', 'amount', 'transaction_date']);

        $categoryBreakdown = $topCategories->map(function ($cat) {
            return ($cat->category ?? 'Umum') . ': Rp ' . number_format($cat->total, 0, ',', '.');
        })->implode(', ');

        $recentList = $recentTransactions->map(function ($trx) {
            return $trx->transaction_date . ' - ' . $trx->title . ' (' . $trx->type . '): Rp ' . number_format($trx->amount, 0, ',', '.');
        })->implode("\n");

        $savingsRate = $income > 0 ? round((($income - $expense) / $income) * 100, 1) : 0;

        $prompt = "Kamu adalah AI Financial Advisor profesional. Analisis data keuangan berikut dan berikan saran dalam Bahasa Indonesia yang jelas dan actionable.

DATA KEUANGAN USER:
- Total Pendapatan: Rp " . number_format($income, 0, ',', '.') . "
- Total Pengeluaran: Rp " . number_format($expense, 0, ',', '.') . "
- Saldo: Rp " . number_format($balance, 0, ',', '.') . "
- Savings Rate: {$savingsRate}%
- Top Kategori Pengeluaran: {$categoryBreakdown}

TRANSAKSI TERAKHIR:
{$recentList}

Berikan analisis dalam format berikut:
1. 📊 FINANCIAL HEALTH SCORE (0-100) — beri skor dan penjelasan singkat
2. 💡 ANALISIS POLA PENGELUARAN — identifikasi pola spending
3. 💰 TIPS MENABUNG — 3 tips praktis berdasarkan data
4. ⚠️ PERINGATAN — hal yang perlu diwaspadai
5. 🎯 REKOMENDASI BUDGET — saran alokasi budget ideal

Jawab dengan ringkas, gunakan emoji, dan buat mudah dipahami.";

        $apiKey = config('services.gemini.key', env('GEMINI_API_KEY', ''));

        if (empty($apiKey)) {
            return response()->json([
                'success' => true,
                'response' => $this->getFallbackAnalysis($income, $expense, $balance, $savingsRate, $topCategories)
            ]);
        }

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}";

            $data = [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1024,
                ]
            ];

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);

            $response = curl_exec($ch);
            $curlError = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($curlError) {
                return response()->json([
                    'success' => true,
                    'response' => "⚠️ **Koneksi ke Gemini AI gagal:** {$curlError}\n\n" . $this->getFallbackAnalysis($income, $expense, $balance, $savingsRate, $topCategories)
                ]);
            }

            if ($httpCode === 200) {
                $result = json_decode($response, true);
                $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Tidak ada respons dari AI.';
                return response()->json(['success' => true, 'response' => $text]);
            }

            $errorBody = json_decode($response, true);
            $errorMsg = $errorBody['error']['message'] ?? 'HTTP ' . $httpCode;
            return response()->json([
                'success' => true,
                'response' => "⚠️ **Gemini API Error ({$httpCode}):** {$errorMsg}\n\nMenampilkan analisis fallback:\n\n" . $this->getFallbackAnalysis($income, $expense, $balance, $savingsRate, $topCategories)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => true,
                'response' => "⚠️ **Error:** " . $e->getMessage() . "\n\n" . $this->getFallbackAnalysis($income, $expense, $balance, $savingsRate, $topCategories)
            ]);
        }
    }

    private function getFallbackAnalysis($income, $expense, $balance, $savingsRate, $topCategories)
    {
        $healthScore = min(100, max(0, $savingsRate * 2 + 20));
        $healthLabel = $healthScore >= 80 ? 'Excellent' : ($healthScore >= 60 ? 'Good' : ($healthScore >= 40 ? 'Fair' : 'Needs Improvement'));

        $topCatText = $topCategories->map(function ($c) use ($expense) {
            $pct = $expense > 0 ? round(($c->total / $expense) * 100, 1) : 0;
            return "• " . ($c->category ?? 'Umum') . ": Rp " . number_format($c->total, 0, ',', '.') . " ({$pct}%)";
        })->implode("\n");

        $idealSaving = $income > 0 ? number_format($income * 0.2, 0, ',', '.') : '0';

        return "📊 **FINANCIAL HEALTH SCORE: {$healthScore}/100 — {$healthLabel}**
Savings rate kamu {$savingsRate}%. " . ($savingsRate >= 20 ? "Bagus! Kamu sudah di atas standar minimum." : "Target idealnya minimal 20%.") . "

💡 **ANALISIS POLA PENGELUARAN**
{$topCatText}
Total pengeluaran Rp " . number_format($expense, 0, ',', '.') . " dari pendapatan Rp " . number_format($income, 0, ',', '.') . ".

💰 **TIPS MENABUNG**
1. Terapkan aturan 50/30/20: 50% kebutuhan, 30% keinginan, 20% tabungan
2. Catat setiap pengeluaran kecil — pengeluaran kecil yang rutin bisa jadi besar
3. Buat target tabungan bulanan minimal Rp {$idealSaving}

⚠️ **PERINGATAN**
" . ($savingsRate < 10 ? "• Savings rate kamu sangat rendah! Perlu segera mengurangi pengeluaran." : "• Pastikan kamu punya dana darurat minimal 3-6 bulan pengeluaran.") . "
• Review kategori pengeluaran terbesar dan cari cara untuk mengoptimalkannya.

🎯 **REKOMENDASI BUDGET**
• Kebutuhan pokok: Rp " . number_format($income * 0.5, 0, ',', '.') . " (50%)
• Keinginan: Rp " . number_format($income * 0.3, 0, ',', '.') . " (30%)
• Tabungan & Investasi: Rp " . number_format($income * 0.2, 0, ',', '.') . " (20%)

💡 *Tambahkan GEMINI_API_KEY di file .env untuk mendapatkan analisis AI yang lebih personal dan mendalam.*";
    }
}
