<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Keuangan - {{ $monthName }}</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Helvetica','Arial',sans-serif;color:#1a1a2e;font-size:12px;line-height:1.5;background:#fff}
.header{background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;padding:30px;margin-bottom:25px}
.header h1{font-size:22px;margin-bottom:4px}
.header p{font-size:11px;opacity:.85}
.meta{display:flex;justify-content:space-between;margin-bottom:20px;padding:0 10px}
.meta-item{text-align:center}
.meta-label{font-size:10px;color:#6b7280;text-transform:uppercase;letter-spacing:1px}
.meta-value{font-size:16px;font-weight:bold;margin-top:2px}
.stats{width:100%;border-collapse:collapse;margin-bottom:25px}
.stats td{padding:15px 20px;text-align:center;width:33.33%}
.stat-card{border-radius:8px;padding:15px}
.stat-balance{background:#eef2ff;border:1px solid #c7d2fe}
.stat-income{background:#ecfdf5;border:1px solid #a7f3d0}
.stat-expense{background:#fef2f2;border:1px solid #fecaca}
.stat-label{font-size:10px;color:#6b7280;text-transform:uppercase;letter-spacing:0.5px}
.stat-value{font-size:18px;font-weight:bold;margin-top:4px}
.text-indigo{color:#4f46e5}
.text-emerald{color:#059669}
.text-rose{color:#e11d48}
.section-title{font-size:14px;font-weight:bold;color:#1a1a2e;margin:20px 0 10px;padding-bottom:6px;border-bottom:2px solid #e5e7eb}
table.transactions{width:100%;border-collapse:collapse;font-size:11px}
table.transactions th{background:#f8fafc;color:#6b7280;font-size:9px;text-transform:uppercase;letter-spacing:0.5px;padding:8px 10px;text-align:left;border-bottom:2px solid #e5e7eb}
table.transactions td{padding:8px 10px;border-bottom:1px solid #f1f5f9}
table.transactions tr:nth-child(even){background:#fafbfc}
.badge{padding:2px 8px;border-radius:10px;font-size:9px;font-weight:600}
.badge-income{background:#ecfdf5;color:#059669}
.badge-expense{background:#fef2f2;color:#e11d48}
.amount-income{color:#059669;font-weight:600}
.amount-expense{color:#e11d48;font-weight:600}
.category-table{width:100%;border-collapse:collapse;font-size:11px;margin-top:10px}
.category-table th{background:#f8fafc;padding:8px 10px;text-align:left;font-size:9px;text-transform:uppercase;color:#6b7280;border-bottom:2px solid #e5e7eb}
.category-table td{padding:8px 10px;border-bottom:1px solid #f1f5f9}
.bar-bg{background:#e5e7eb;border-radius:4px;height:8px;width:100%}
.bar-fill{background:linear-gradient(90deg,#4f46e5,#7c3aed);border-radius:4px;height:8px}
.footer{margin-top:30px;padding-top:15px;border-top:1px solid #e5e7eb;text-align:center;font-size:9px;color:#9ca3af}
.page-break{page-break-after:always}
</style>
</head>
<body>
<div class="header">
<h1>📊 Laporan Keuangan</h1>
<p>Periode: {{ $monthName }} | Dibuat untuk: {{ $userName }} | Tanggal cetak: {{ date('d/m/Y H:i') }}</p>
</div>

<table class="stats">
<tr>
<td><div class="stat-card stat-balance"><div class="stat-label">Total Saldo</div><div class="stat-value text-indigo">Rp {{ number_format($balance, 0, ',', '.') }}</div></div></td>
<td><div class="stat-card stat-income"><div class="stat-label">Total Pendapatan</div><div class="stat-value text-emerald">Rp {{ number_format($income, 0, ',', '.') }}</div></div></td>
<td><div class="stat-card stat-expense"><div class="stat-label">Total Pengeluaran</div><div class="stat-value text-rose">Rp {{ number_format($expense, 0, ',', '.') }}</div></div></td>
</tr>
</table>

@if($categoryExpenses->count() > 0)
<div class="section-title">📁 Pengeluaran per Kategori</div>
<table class="category-table">
<thead><tr><th>Kategori</th><th>Jumlah Transaksi</th><th>Total</th><th style="width:30%">Proporsi</th></tr></thead>
<tbody>
@foreach($categoryExpenses as $cat)
<tr>
<td style="font-weight:600">{{ $cat['category'] }}</td>
<td>{{ $cat['count'] }}x</td>
<td class="amount-expense">Rp {{ number_format($cat['total'], 0, ',', '.') }}</td>
<td><div class="bar-bg"><div class="bar-fill" style="width:{{ $expense > 0 ? round(($cat['total']/$expense)*100) : 0 }}%"></div></div><span style="font-size:9px;color:#6b7280">{{ $expense > 0 ? round(($cat['total']/$expense)*100,1) : 0 }}%</span></td>
</tr>
@endforeach
</tbody>
</table>
@endif

<div class="section-title">📋 Detail Transaksi</div>
<table class="transactions">
<thead><tr><th>No</th><th>Tanggal</th><th>Deskripsi</th><th>Kategori</th><th>Tipe</th><th style="text-align:right">Jumlah</th></tr></thead>
<tbody>
@forelse($transactions as $i => $trx)
<tr>
<td>{{ $i + 1 }}</td>
<td>{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y') }}</td>
<td style="font-weight:500">{{ $trx->title }}</td>
<td>{{ $trx->category ?? 'Umum' }}</td>
<td><span class="badge {{ $trx->type == 'income' ? 'badge-income' : 'badge-expense' }}">{{ $trx->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}</span></td>
<td style="text-align:right" class="{{ $trx->type == 'income' ? 'amount-income' : 'amount-expense' }}">{{ $trx->type == 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
</tr>
@empty
<tr><td colspan="6" style="text-align:center;padding:20px;color:#9ca3af">Tidak ada transaksi pada periode ini.</td></tr>
@endforelse
</tbody>
</table>

<div class="footer">
<p>Laporan ini digenerate otomatis oleh <strong>Bromanto Keuangan</strong> — Sistem Manajemen Keuangan Pribadi</p>
<p>© {{ date('Y') }} Bromanto Keuangan. All rights reserved.</p>
</div>
</body>
</html>
