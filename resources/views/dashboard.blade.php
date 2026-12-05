<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Dashboard manajemen keuangan pribadi Bromanto Keuangan untuk mencatat transaksi, rekening, kategori, anggaran, dan analisis finansial.">
<title>Dashboard - Bromanto Keuangan</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>if(localStorage.getItem('theme')==='light')document.documentElement.classList.add('light');if(localStorage.getItem('hide_amounts')==='1')document.documentElement.classList.add('hide-amounts');</script>
@vite(['resources/css/app.css', 'resources/js/dashboard.js'])
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=optional" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=optional" rel="stylesheet"></noscript>
<style>
body{font-family:'Inter',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background-color:#0b0f19}
.glass{background:rgba(11,15,25,0.94);border-bottom:1px solid #1e293b}
.glass-card{background:#111827;border:1px solid #1f2937;box-shadow:0 1px 2px rgba(0,0,0,0.25)}
.glass-card:hover{border-color:#334155}
.glow-indigo,.glow-emerald,.glow-rose{box-shadow:0 1px 2px rgba(0,0,0,0.25)}
.glow-input:focus{box-shadow:0 0 0 2px rgba(16,185,129,0.22);border-color:#10b981!important}
.gradient-text{color:#f8fafc}
@keyframes pulse-glow{0%,100%{opacity:.4}50%{opacity:.8}}
.typing-dot{animation:pulse-glow 1.4s ease-in-out infinite}
.typing-dot:nth-child(2){animation-delay:.2s}
.typing-dot:nth-child(3){animation-delay:.4s}
.modal-layer{transition:opacity .2s ease}
.modal-layer.hidden{display:none;opacity:0}
.modal-layer:not(.hidden){display:flex;opacity:1}
.ai-response p{margin-bottom:0.65rem;line-height:1.65}
.ai-response p:last-child{margin-bottom:0}
.ai-response ul,.ai-response ol{margin:0.4rem 0 0.75rem 1.15rem;space-y:0.25rem}
.ai-response ul{list-style-type:disc}
.ai-response ol{list-style-type:decimal}
.ai-response li{margin-bottom:0.3rem}
.ai-response strong{color:#34d399}
.budget-bar{height:7px;border-radius:9999px;background:#1f2937;overflow:hidden}
.budget-bar-fill{height:100%;border-radius:9999px;transition:width .4s ease}
@keyframes fadeIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.fade-in{animation:fadeIn .25s ease}
</style>
</head>
<body class="text-slate-200 min-h-screen antialiased">

<!-- Navbar -->
<nav aria-label="Navigasi utama" class="glass sticky top-0 z-50 px-6 py-3.5 flex justify-between items-center mb-8">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
</div>
<h1 class="text-lg font-bold tracking-tight text-white">Bromanto Keuangan</h1>
</div>
<div class="flex items-center gap-3">
<a href="#" onclick="openSection('budget');return false" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-400 hover:text-white bg-white/5 rounded-lg hover:bg-white/10 transition">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"/></svg>
Budget
</a>
<a href="#" onclick="openSection('recurring');return false" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-400 hover:text-white bg-white/5 rounded-lg hover:bg-white/10 transition">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
Rutin
</a>
<a href="#" onclick="openSection('accounts');return false" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-400 hover:text-white bg-white/5 rounded-lg hover:bg-white/10 transition">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
Rekening
</a>
<a href="#" onclick="openSection('categories');return false" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-400 hover:text-white bg-white/5 rounded-lg hover:bg-white/10 transition">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
Kategori
</a>
<span class="text-sm font-medium text-gray-400 hidden sm:block">{{ Auth::user()->name }}</span>
<button type="button" id="privacyToggleBtn" onclick="togglePrivacy()" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 transition-colors" title="Sembunyikan / Tampilkan nominal" aria-label="Sembunyikan atau tampilkan nominal" aria-pressed="false">
<svg class="privacy-eye-open h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
<svg class="privacy-eye-closed h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
</button>
<button type="button" onclick="toggleTheme()" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 transition-colors" title="Ganti tema Terang / Gelap" aria-label="Ganti tema">
<svg class="theme-sun h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
<svg class="theme-moon h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
</button>
<button type="button" onclick="openResetModal()" class="flex items-center gap-1.5 px-3 py-2 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-lg font-medium hover:bg-amber-500/20 transition text-xs sm:text-sm" title="Reset data keuangan">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
<span>Reset</span>
</button>
<form method="POST" action="{{ route('logout') }}">@csrf
<button type="submit" class="px-4 py-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg font-medium hover:bg-red-500/20 transition text-sm">Logout</button>
</form>
</div>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 relative z-10">
@if(session('success'))
<div id="flashSuccess" class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl mb-8 flex items-center gap-3 fade-in">
<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
<p class="font-medium text-sm">{{ session('success') }}</p>
<button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="ml-auto text-emerald-400/70 hover:text-emerald-400">&times;</button>
</div>
@endif
@if($errors->any())
<div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl mb-8">
<ul class="list-disc pl-5 text-sm font-medium">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
<div class="glass-card rounded-2xl p-5 transition-colors overflow-hidden">
<div class="flex items-center gap-4 min-w-0">
<div class="p-3 bg-slate-800 text-slate-200 rounded-xl shrink-0"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg></div>
<div class="min-w-0 flex-1"><p class="text-xs font-medium text-slate-400 mb-1">Total Saldo</p><p class="text-lg xl:text-xl font-bold text-white amount-wrap leading-snug"><span class="sensitive-val">Rp {{ number_format($balance, 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">Rp ••••••</span></p></div>
</div></div>
<div class="glass-card rounded-2xl p-5 transition-colors overflow-hidden">
<div class="flex items-center gap-4 min-w-0">
<div class="p-3 bg-emerald-500/10 text-emerald-400 rounded-xl shrink-0"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div>
<div class="min-w-0 flex-1"><p class="text-xs font-medium text-slate-400 mb-1">Total Pendapatan</p><p class="text-lg xl:text-xl font-bold text-emerald-400 amount-wrap leading-snug"><span class="sensitive-val">Rp {{ number_format($income, 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">Rp ••••••</span></p></div>
</div></div>
<div class="glass-card rounded-2xl p-5 transition-colors overflow-hidden">
<div class="flex items-center gap-4 min-w-0">
<div class="p-3 bg-rose-500/10 text-rose-400 rounded-xl shrink-0"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg></div>
<div class="min-w-0 flex-1"><p class="text-xs font-medium text-slate-400 mb-1">Total Pengeluaran</p><p class="text-lg xl:text-xl font-bold text-rose-400 amount-wrap leading-snug"><span class="sensitive-val">Rp {{ number_format($expense, 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">Rp ••••••</span></p></div>
</div></div>
<div class="glass-card rounded-2xl p-5 transition-colors overflow-hidden">
<div class="flex items-center gap-4 min-w-0">
<div class="p-3 bg-sky-500/10 text-sky-400 rounded-xl shrink-0"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
<div class="min-w-0 flex-1"><p class="text-xs font-medium text-slate-400 mb-1">Anggaran</p><p class="text-lg xl:text-xl font-bold text-white">{{ $budgets->count() }} Aktif</p></div>
</div></div>
</div>

<!-- Filter Bar -->
<div class="glass-card rounded-2xl p-4 mb-8">
<form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-3">
<div class="flex-1 min-w-[150px]">
<label for="filter_from" class="block text-xs font-semibold text-slate-400 mb-1">Dari</label>
<input id="filter_from" type="date" name="from" value="{{ request('from') }}" class="w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:border-emerald-500 transition text-sm text-white">
</div>
<div class="flex-1 min-w-[150px]">
<label for="filter_to" class="block text-xs font-semibold text-slate-400 mb-1">Sampai</label>
<input id="filter_to" type="date" name="to" value="{{ request('to') }}" class="w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:border-emerald-500 transition text-sm text-white">
</div>
<div class="w-32">
<label for="filter_type" class="block text-xs font-semibold text-slate-400 mb-1">Tipe</label>
<select id="filter_type" name="type" class="w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:border-emerald-500 transition text-sm text-white">
<option value="" class="bg-gray-900">Semua</option>
<option value="income" {{ request('type')=='income'?'selected':'' }} class="bg-gray-900">Pemasukan</option>
<option value="expense" {{ request('type')=='expense'?'selected':'' }} class="bg-gray-900">Pengeluaran</option>
</select>
</div>
<div class="w-40">
<label for="filter_category" class="block text-xs font-semibold text-slate-400 mb-1">Kategori</label>
<select id="filter_category" name="category" class="w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:border-emerald-500 transition text-sm text-white">
<option value="" class="bg-gray-900">Semua</option>
@foreach($categories as $cat)
<option value="{{ $cat }}" {{ request('category')==$cat?'selected':'' }} class="bg-gray-900">{{ $cat }}</option>
@endforeach
</select>
</div>
<div class="flex-1 min-w-[150px]">
<label for="filter_search" class="block text-xs font-semibold text-slate-400 mb-1">Cari</label>
<input id="filter_search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari transaksi..." class="w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:border-emerald-500 transition text-sm text-white placeholder-slate-400">
</div>
<button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-500 transition text-sm">Filter</button>
@if(request()->anyFilled(['from','to','type','category','search']))
<a href="{{ route('dashboard') }}" class="px-4 py-2 bg-white/5 text-gray-400 border border-white/10 rounded-lg font-medium hover:bg-white/10 transition text-sm">Reset</a>
@endif
</form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2 space-y-8 min-w-0">

<!-- Chart -->
<div class="glass-card rounded-2xl p-6">
<div class="flex justify-between items-center mb-6">
<h2 class="text-lg font-bold text-white"> Ringkasan Keuangan ({{ date('Y') }})</h2>
<div class="flex gap-2">
<a href="{{ route('export.csv') }}?{{ http_build_query(request()->only(['from','to','type'])) }}" class="flex items-center gap-1.5 px-3 py-2 bg-white/5 text-gray-400 border border-white/10 rounded-lg font-medium hover:bg-white/10 transition text-xs">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
CSV
</a>
<a href="{{ route('export.pdf') }}?month={{ date('m') }}&year={{ date('Y') }}" class="flex items-center gap-1.5 px-3 py-2 bg-emerald-500/15 text-emerald-400 border border-emerald-500/20 rounded-lg font-medium hover:bg-emerald-500/25 transition text-xs">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
PDF
</a>
</div>
</div>
<div class="relative h-72 w-full"><canvas id="financeChart"></canvas></div>
</div>

<!-- Pie Chart: Category Breakdown -->
<div class="glass-card rounded-2xl p-6">
<div class="flex justify-between items-center mb-4">
<h2 class="text-lg font-bold text-white"> Pengeluaran per Kategori ({{ date('F Y') }})</h2>
</div>
@if($pieData->isNotEmpty())
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="relative h-64"><canvas id="pieChart"></canvas></div>
<div class="space-y-3 flex flex-col justify-center">
@foreach($pieLabels as $i => $label)
<div class="flex items-center justify-between gap-3 text-sm min-w-0">
<div class="flex items-center gap-2 min-w-0">
<span class="w-3 h-3 rounded-full shrink-0" style="background: {{ ['#6366f1','#10b981','#f43f5e','#f59e0b','#8b5cf6','#ec4899','#14b8a6','#f97316'][$i % 8] }}"></span>
<span class="text-gray-400 truncate">{{ $label }}</span>
</div>
<span class="font-semibold text-white text-right shrink-0 max-w-[55%] amount-wrap"><span class="sensitive-val">Rp {{ number_format($pieData[$i], 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">Rp ••••••</span></span>
</div>
@endforeach
</div>
</div>
@else
<div class="text-center py-8 text-slate-400 text-sm">Belum ada data pengeluaran bulan ini.</div>
@endif
</div>

<!-- Budget Progress -->
<div class="glass-card rounded-2xl p-6" id="budgetSection">
<div class="flex justify-between items-center mb-6">
<h2 class="text-lg font-bold text-white"> Anggaran Bulanan</h2>
<button type="button" onclick="openBudgetModal()" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg font-medium hover:bg-emerald-500/20 transition text-xs">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
Tambah Anggaran
</button>
</div>
@if($budgets->isNotEmpty())
<div class="space-y-4">
@foreach($budgets as $budget)
@php
$pct = $budget['percentage'];
$barColor = $pct > 100 ? 'bg-rose-500' : ($pct > 80 ? 'bg-amber-500' : 'bg-emerald-500');
$textColor = $pct > 100 ? 'text-rose-400' : ($pct > 80 ? 'text-amber-400' : 'text-emerald-400');
@endphp
<div>
<div class="flex flex-wrap justify-between items-center gap-x-3 gap-y-1 mb-1.5">
<div class="flex items-center gap-2 min-w-0">
<span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: {{ $budget['category_color'] }}"></span>
<span class="text-sm font-medium text-gray-300 truncate">{{ $budget['category_name'] }}</span>
</div>
<div class="flex items-center gap-2 flex-wrap justify-end min-w-0">
<span class="text-xs {{ $textColor }} font-semibold">{{ $pct }}%</span>
<span class="text-xs text-slate-400 amount-wrap"><span class="sensitive-val">Rp {{ number_format($budget['spent'], 0, ',', '.') }} / Rp {{ number_format($budget['amount'], 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">Rp •••••• / Rp ••••••</span></span>
<button type="button" onclick="openBudgetModal({{ $budget['id'] }})" aria-label="Edit anggaran {{ $budget['category_name'] }}" class="p-1.5 text-emerald-400 hover:text-emerald-300 transition" title="Edit">✎</button>
<button type="button" onclick="deleteBudget({{ $budget['id'] }})" aria-label="Hapus anggaran {{ $budget['category_name'] }}" class="p-1.5 text-rose-400 hover:text-rose-300 transition" title="Hapus">✕</button>
</div>
</div>
<div class="budget-bar">
<div class="budget-bar-fill {{ $barColor }}" style="width: {{ min($pct, 100) }}%"></div>
</div>
</div>
@endforeach
</div>
@else
<div class="text-center py-6">
<p class="text-slate-400 text-sm mb-4">Belum ada anggaran bulan ini. Buat anggaran untuk mengontrol pengeluaran!</p>
<button onclick="openBudgetModal()" class="px-4 py-2 bg-emerald-600/15 text-emerald-400 border border-emerald-500/20 rounded-lg font-medium hover:bg-emerald-600/25 transition text-sm">Buat Anggaran</button>
</div>
@endif
</div>

<!-- AI Financial Advisor -->
<div class="glass-card rounded-2xl p-6">
<div class="flex items-center justify-between gap-2 mb-3">
<h2 class="text-lg font-bold text-white flex items-center gap-2">Financial Advisor</h2>
@if($aiMode === 'gemini')
<span id="aiModeBadge" class="text-xs font-medium text-emerald-300 bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-1 rounded-full">✨ Gemini AI</span>
@else
<span id="aiModeBadge" class="text-xs font-medium text-emerald-300 bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-1 rounded-full" title="Mode lokal aktif. Tambahkan GEMINI_API_KEY di .env untuk mengaktifkan Gemini AI.">⚡ Smart Analyzer</span>
@endif
</div>
<p class="text-slate-400 text-sm mb-4">Analisis skor kesehatan finansial, tren bulan ini vs bulan lalu, burn rate harian, proyeksi saldo, dan saran konkret dari data transaksimu.</p>
<button type="button" onclick="analyzeFinance()" id="aiBtn" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2.5 rounded-xl transition-colors flex items-center justify-center gap-2 text-sm">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
<span id="aiBtnText">Analisis Keuangan Saya</span>
</button>
<div id="aiLoading" class="hidden mt-4 flex items-center gap-2 text-slate-400">
<div class="flex gap-1"><div class="w-2 h-2 bg-emerald-400 rounded-full typing-dot"></div><div class="w-2 h-2 bg-emerald-400 rounded-full typing-dot"></div><div class="w-2 h-2 bg-emerald-400 rounded-full typing-dot"></div></div>
<span class="text-sm">Sedang menganalisis data keuanganmu...</span>
</div>
<div id="aiMetrics" class="hidden mt-4 space-y-3 fade-in"></div>
<div id="aiResult" class="hidden mt-4 bg-slate-900/70 border border-slate-800 rounded-xl p-5 ai-response text-sm text-slate-300 fade-in"></div>
</div>

<!-- Recurring Transactions -->
<div class="glass-card rounded-2xl p-6" id="recurringSection">
<div class="flex justify-between items-center mb-4">
<h2 class="text-lg font-bold text-white"> Transaksi Rutin</h2>
<button type="button" onclick="openRecurringModal()" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg font-medium hover:bg-emerald-500/20 transition text-xs">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
Tambah Rutin
</button>
</div>
<div id="recurringList">
@if($recurringTransactions->isNotEmpty())
<div class="space-y-3">
@foreach($recurringTransactions as $rec)
@php
$recSign = $rec->type === 'income' ? '+' : '-';
$recColor = $rec->type === 'income' ? 'text-emerald-400' : 'text-rose-400';
$recFreq = ['daily' => 'hari', 'weekly' => 'minggu', 'monthly' => 'bulan', 'yearly' => 'tahun'][$rec->frequency] ?? 'bulan';
@endphp
<div class="flex items-center justify-between gap-3 p-3 bg-white/5 rounded-xl">
<div class="flex items-center gap-3 min-w-0 flex-1">
<div class="p-2 rounded-lg shrink-0 {{ $rec->type === 'income' ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400' }}">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
</div>
<div class="min-w-0"><p class="text-sm font-medium text-white truncate">{{ $rec->title }}</p>
<p class="text-xs text-slate-400 truncate">Setiap {{ $recFreq }} · {{ $rec->category ?: 'General' }}@if($rec->account) · {{ $rec->account->name }}@endif · {{ $rec->next_date->format('Y-m-d') }}</p></div>
</div>
<div class="flex items-center gap-2 shrink-0 max-w-[50%]">
<span class="text-sm font-semibold {{ $recColor }} amount-wrap text-right"><span class="sensitive-val">{{ $recSign }} Rp {{ number_format($rec->amount, 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">{{ $recSign }} Rp ••••••</span></span>
<button type="button" onclick="openRecurringModal({{ $rec->id }})" aria-label="Edit transaksi rutin {{ $rec->title }}" class="p-1.5 text-emerald-400 hover:text-emerald-300 transition shrink-0" title="Edit">✎</button>
<button type="button" onclick="deleteRecurring({{ $rec->id }})" aria-label="Hapus transaksi rutin {{ $rec->title }}" class="p-1.5 text-rose-400 hover:text-rose-300 transition shrink-0" title="Hapus">✕</button>
</div>
</div>
@endforeach
</div>
@else
<div class="text-center py-6 text-slate-400 text-sm">Belum ada transaksi rutin. <button type="button" onclick="openRecurringModal()" class="text-emerald-400 hover:underline">Tambah</button></div>
@endif
</div>
</div>

<!-- Transaction Table -->
<div class="glass-card rounded-2xl p-6">
<div class="flex justify-between items-center mb-6">
<h2 class="text-lg font-bold text-white"> Transaksi Terbaru</h2>
<span class="text-xs text-slate-400">Hal {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }} ({{ $transactions->total() }} total)</span>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead><tr class="text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-white/10">
<th class="pb-3 px-2">Date</th><th class="pb-3 px-2">Description</th><th class="pb-3 px-2">Category</th><th class="pb-3 px-2 text-right">Jumlah</th><th class="pb-3 px-2 text-center">Actions</th>
</tr></thead>
<tbody class="divide-y divide-white/5">
@forelse($transactions as $trx)
<tr class="hover:bg-white/5 transition">
<td class="py-4 px-2 text-sm text-gray-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}</td>
<td class="py-4 px-2 text-sm font-medium text-white max-w-[220px] amount-wrap">{{ $trx->title }}</td>
<td class="py-4 px-2 text-sm"><span class="inline-block max-w-[160px] truncate align-middle px-2.5 py-1 rounded-full text-xs font-medium bg-white/5 text-gray-400 border border-white/10">{{ $trx->category ?? 'General' }}</span></td>
<td class="py-4 px-2 text-sm text-right font-semibold max-w-[240px] amount-wrap {{ $trx->type == 'income' ? 'text-emerald-400' : 'text-rose-400' }}"><span class="sensitive-val">{{ $trx->type == 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">{{ $trx->type == 'income' ? '+' : '-' }} Rp ••••••</span></td>
<td class="py-4 px-2 text-sm flex items-center justify-center gap-2">
<button type="button" onclick='openEditModal({{ $trx->id }}, @js($trx->title), @js($trx->type), @js($trx->category), {{ $trx->amount }}, @js($trx->transaction_date), {{ $trx->account_id ?? "null" }})' aria-label="Edit transaksi {{ $trx->title }}" class="p-1.5 text-emerald-400 hover:bg-emerald-500/10 rounded-lg transition" title="Edit"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
<form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')
<button type="submit" aria-label="Hapus transaksi {{ $trx->title }}" class="p-1.5 text-rose-400 hover:bg-rose-500/10 rounded-lg transition" title="Hapus"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
</form>
</td>
</tr>
@empty
<tr><td colspan="5" class="py-8 text-center text-slate-400 text-sm">Belum ada transaksi.</td></tr>
@endforelse
</tbody></table>
</div>
@if($transactions->hasPages())
<div class="mt-6">
{{ $transactions->links() }}
</div>
@endif
</div>

</div>

<!-- Sidebar -->
<div class="lg:col-span-1 space-y-6 min-w-0">

<!-- Add Transaction -->
<div class="glass-card rounded-2xl p-6">
<h2 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
Tambah Transaksi
</h2>
<form action="{{ route('transactions.store') }}" method="POST">@csrf
<div class="space-y-4">
<div><label for="trx_title" class="block text-sm font-semibold text-gray-300 mb-1">Judul</label>
<input id="trx_title" type="text" name="title" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white placeholder-slate-400" placeholder="Contoh: Belanja Bulanan"></div>
<div class="grid grid-cols-2 gap-4">
<div><label for="trx_type" class="block text-sm font-semibold text-gray-300 mb-1">Tipe</label>
<select id="trx_type" name="type" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"><option value="income" class="bg-gray-900">Pemasukan</option><option value="expense" selected class="bg-gray-900">Pengeluaran</option></select></div>
<div><label for="trx_category" class="block text-sm font-semibold text-gray-300 mb-1">Kategori</label>
<input id="trx_category" type="text" name="category" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white placeholder-slate-400" placeholder="Makanan, Listrik" list="categoryList">
<datalist id="categoryList">@foreach($categories as $cat)<option value="{{ $cat }}">@endforeach</datalist>
</div>
</div>
@if($accounts->isNotEmpty())
<div><label for="trx_account_id" class="block text-sm font-semibold text-gray-300 mb-1">Rekening</label>
<select id="trx_account_id" name="account_id" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
<option value="" class="bg-gray-900">Tanpa rekening</option>
@foreach($accounts as $acc)
<option value="{{ $acc->id }}" class="account-balance-opt bg-gray-900" data-full="{{ $acc->name }} (Rp {{ number_format($acc->balance, 0, ',', '.') }})" data-masked="{{ $acc->name }} (Rp ••••••)">{{ $acc->name }} (Rp {{ number_format($acc->balance, 0, ',', '.') }})</option>
@endforeach
</select></div>
@endif
<div><label for="trx_amount" class="block text-sm font-semibold text-gray-300 mb-1">Jumlah (Rp)</label>
<div class="relative"><div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><span class="text-slate-400 text-sm font-medium">Rp</span></div>
<input id="trx_amount" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="15" name="amount" required class="glow-input w-full pl-10 pr-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white placeholder-slate-400" placeholder="0" title="Maksimal 15 digit (Rp 999.999.999.999.999)" oninput="sanitizeAmountInput(this)"></div></div>
<div><label for="trx_date" class="block text-sm font-semibold text-gray-300 mb-1">Tanggal</label>
<input id="trx_date" type="date" name="transaction_date" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" value="{{ date('Y-m-d') }}"></div>
<button type="submit" class="w-full mt-2 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm">Simpan Transaksi</button>
</div></form>
</div>

<!-- Accounts Summary -->
<div class="glass-card rounded-2xl p-6" id="accountsSection">
<div class="flex justify-between items-center mb-4">
<h2 class="text-lg font-bold text-white"> Rekening</h2>
<button type="button" onclick="openAccountModal()" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg font-medium hover:bg-emerald-500/20 transition text-xs">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
Tambah
</button>
</div>
<div id="accountsList">
@if($accounts->isNotEmpty())
<div class="space-y-3">
@foreach($accounts as $acc)
<div class="flex items-center justify-between gap-3 p-3 bg-white/5 rounded-xl">
<div class="flex items-center gap-3 min-w-0 flex-1">
<div class="p-2 rounded-lg shrink-0 {{ $acc->type=='bank' ? 'bg-blue-500/15 text-blue-400' : ($acc->type=='e-wallet' ? 'bg-purple-500/15 text-purple-400' : 'bg-emerald-500/15 text-emerald-400') }}">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
</div>
<div class="min-w-0"><p class="text-sm font-medium text-white truncate">{{ $acc->name }}</p>
<p class="text-xs text-slate-400 capitalize">{{ $acc->type }}</p></div>
</div>
<div class="flex items-center gap-1.5 shrink-0 max-w-[55%]">
<span class="text-sm font-semibold amount-wrap text-right {{ $acc->balance >= 0 ? 'text-emerald-400' : 'text-rose-400' }}"><span class="sensitive-val">Rp {{ number_format($acc->balance, 0, ',', '.') }}</span><span class="sensitive-mask" aria-hidden="true">Rp ••••••</span></span>
<button type="button" onclick="openAccountModal({{ $acc->id }}, @js($acc->name), @js($acc->type), {{ $acc->balance }})" aria-label="Edit rekening {{ $acc->name }}" class="p-1.5 text-emerald-400 hover:text-emerald-300 transition shrink-0" title="Edit">✎</button>
<button type="button" onclick="deleteAccount({{ $acc->id }})" aria-label="Hapus rekening {{ $acc->name }}" class="p-1.5 text-rose-400 hover:text-rose-300 transition shrink-0" title="Hapus">✕</button>
</div>
</div>
@endforeach
</div>
@else
<p class="text-slate-400 text-sm text-center py-4">Belum ada rekening. <button type="button" onclick="openAccountModal()" class="text-emerald-400 hover:underline">Tambah</button></p>
@endif
</div>
</div>

<!-- Categories Summary -->
<div class="glass-card rounded-2xl p-6" id="categoriesSection">
<div class="flex justify-between items-center mb-4">
<h2 class="text-lg font-bold text-white">Kategori</h2>
<button type="button" onclick="openCategoryModal()" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg font-medium hover:bg-emerald-500/20 transition text-xs">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
Tambah
</button>
</div>
<div id="categoriesList">
@if($managedCategories->isNotEmpty())
<div class="space-y-2.5">
@foreach($managedCategories as $cat)
@php
$catTypeLabel = ['income' => 'Pemasukan', 'expense' => 'Pengeluaran', 'both' => 'Keduanya'][$cat->type] ?? $cat->type;
@endphp
<div class="flex items-center justify-between p-2.5 bg-white/5 rounded-xl">
<div class="flex items-center gap-2.5 min-w-0">
<span class="w-3 h-3 rounded-full shrink-0" style="background: {{ $cat->color ?? '#6366f1' }}"></span>
<div class="min-w-0">
<p class="text-sm font-medium text-white truncate">{{ $cat->name }}</p>
<p class="text-[11px] text-slate-400">{{ $catTypeLabel }}</p>
</div>
</div>
<div class="flex items-center gap-1.5 shrink-0">
<button type="button" onclick="openCategoryModal({{ $cat->id }}, @js($cat->name), @js($cat->type), @js($cat->color ?? '#6366f1'))" aria-label="Edit kategori {{ $cat->name }}" class="p-1.5 text-emerald-400 hover:text-emerald-300 transition" title="Edit">✎</button>
<button type="button" onclick="deleteCategory({{ $cat->id }})" aria-label="Hapus kategori {{ $cat->name }}" class="p-1.5 text-rose-400 hover:text-rose-300 transition" title="Hapus">✕</button>
</div>
</div>
@endforeach
</div>
@else
<p class="text-slate-400 text-sm text-center py-4">Belum ada kategori khusus. <button type="button" onclick="openCategoryModal()" class="text-emerald-400 hover:underline">Tambah</button></p>
@endif
</div>
</div>

</div>
</div>
</main>

<!-- Edit Transaction Modal -->
<div id="editModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm modal-layer hidden items-center justify-center z-50 p-4">
<div class="glass-card w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
<div class="px-6 py-4 border-b border-white/10 flex justify-between items-center">
<h3 class="text-lg font-bold text-white">Edit Transaksi</h3>
<button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition">✕</button>
</div>
<form id="editForm" method="POST" class="p-6">@csrf @method('PUT')
<div class="space-y-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Judul</label>
<input type="text" name="title" id="edit_title" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
<div class="grid grid-cols-2 gap-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Tipe</label>
<select name="type" id="edit_type" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"><option value="income" class="bg-gray-900">Pemasukan</option><option value="expense" class="bg-gray-900">Pengeluaran</option></select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Kategori</label>
<input type="text" name="category" id="edit_category" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
</div>
@if($accounts->isNotEmpty())
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Rekening</label>
<select name="account_id" id="edit_account_id" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
<option value="" class="bg-gray-900">Tanpa rekening</option>
@foreach($accounts as $acc)
<option value="{{ $acc->id }}" class="account-balance-opt bg-gray-900" data-full="{{ $acc->name }} (Rp {{ number_format($acc->balance, 0, ',', '.') }})" data-masked="{{ $acc->name }} (Rp ••••••)">{{ $acc->name }} (Rp {{ number_format($acc->balance, 0, ',', '.') }})</option>
@endforeach
</select></div>
@endif
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Jumlah (Rp)</label>
<input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="15" name="amount" id="edit_amount" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" title="Maksimal 15 digit (Rp 999.999.999.999.999)" oninput="sanitizeAmountInput(this)"></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Tanggal</label>
<input type="date" name="transaction_date" id="edit_date" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-white/5 border border-white/10 text-gray-300 rounded-lg font-medium hover:bg-white/10 transition text-sm">Batal</button>
<button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-500 transition text-sm">Simpan</button>
</div>
</form></div></div>

<!-- Budget Modal -->
<div id="budgetModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm modal-layer hidden items-center justify-center z-50 p-4">
<div class="glass-card w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
<div class="px-6 py-4 border-b border-white/10 flex justify-between items-center">
<h3 id="budgetModalLabel" class="text-lg font-bold text-white">Tambah Anggaran</h3>
<button onclick="closeBudgetModal()" class="text-gray-400 hover:text-white transition">✕</button>
</div>
<form id="budgetForm" method="POST" class="p-6">
<div class="space-y-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Kategori</label>
<select name="category_id" id="budget_category_id" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
<option value="" class="bg-gray-900">Semua Kategori</option>
</select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Batas Anggaran (Rp)</label>
<input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="15" name="amount" id="budget_amount" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" placeholder="0" title="Maksimal 15 digit (Rp 999.999.999.999.999)" oninput="sanitizeAmountInput(this)"></div>
<div class="grid grid-cols-2 gap-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Periode</label>
<select name="period" id="budget_period" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" onchange="document.getElementById('budget_month_wrapper').classList.toggle('hidden',this.value!=='monthly')">
<option value="monthly" class="bg-gray-900">Bulanan</option>
<option value="yearly" class="bg-gray-900">Tahunan</option>
</select></div>
<div id="budget_month_wrapper"><label class="block text-sm font-semibold text-gray-300 mb-1">Bulan</label>
<select name="month" id="budget_month" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
@foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $i => $m)
<option value="{{ $i+1 }}" {{ date('n')==$i+1?'selected':'' }} class="bg-gray-900">{{ $m }}</option>
@endforeach
</select></div>
</div>
<input type="hidden" name="year" value="{{ date('Y') }}">
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" onclick="closeBudgetModal()" class="px-4 py-2 bg-white/5 border border-white/10 text-gray-300 rounded-lg font-medium hover:bg-white/10 transition text-sm">Batal</button>
<button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-500 transition text-sm">Simpan</button>
</div>
</form></div></div>

<!-- Account Modal -->
<div id="accountModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm modal-layer hidden items-center justify-center z-50 p-4">
<div class="glass-card w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
<div class="px-6 py-4 border-b border-white/10 flex justify-between items-center">
<h3 id="accountModalLabel" class="text-lg font-bold text-white">Tambah Rekening</h3>
<button onclick="closeAccountModal()" class="text-gray-400 hover:text-white transition">✕</button>
</div>
<form id="accountForm" method="POST" class="p-6">
<div class="space-y-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Nama Rekening</label>
<input type="text" name="name" id="account_name" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" placeholder="Contoh: BCA, Cash, GoPay"></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Tipe</label>
<select name="type" id="account_type" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
<option value="cash" class="bg-gray-900">Cash</option>
<option value="bank" class="bg-gray-900">Bank</option>
<option value="e-wallet" class="bg-gray-900">E-Wallet</option>
</select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Saldo Awal (Rp)</label>
<input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="15" name="balance" id="account_balance" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" placeholder="0" title="Maksimal 15 digit (Rp 999.999.999.999.999)" oninput="sanitizeAmountInput(this)"></div>
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" onclick="closeAccountModal()" class="px-4 py-2 bg-white/5 border border-white/10 text-gray-300 rounded-lg font-medium hover:bg-white/10 transition text-sm">Batal</button>
<button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-500 transition text-sm">Simpan</button>
</div>
</form></div></div>

<!-- Category Modal -->
<div id="categoryModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm modal-layer hidden items-center justify-center z-50 p-4">
<div class="glass-card w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
<div class="px-6 py-4 border-b border-white/10 flex justify-between items-center">
<h3 id="categoryModalLabel" class="text-lg font-bold text-white">Tambah Kategori</h3>
<button type="button" onclick="closeCategoryModal()" class="text-gray-400 hover:text-white transition">✕</button>
</div>
<form id="categoryForm" method="POST" class="p-6">
<div class="space-y-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Nama Kategori</label>
<input type="text" name="name" id="category_name" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" placeholder="Contoh: Makanan, Transport, Gaji"></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Tipe</label>
<select name="type" id="category_type" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
<option value="expense" class="bg-gray-900">Pengeluaran</option>
<option value="income" class="bg-gray-900">Pemasukan</option>
<option value="both" class="bg-gray-900">Keduanya</option>
</select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Warna</label>
<div class="flex items-center gap-3">
<input type="color" name="color" id="category_color" value="#6366f1" class="h-9 w-12 bg-transparent border border-white/10 rounded-lg cursor-pointer">
<div class="flex items-center gap-1.5">
@foreach(['#6366f1','#10b981','#f43f5e','#f59e0b','#8b5cf6','#ec4899','#14b8a6','#3b82f6'] as $hex)
<button type="button" onclick="document.getElementById('category_color').value='{{ $hex }}'" class="w-6 h-6 rounded-full border border-white/20 hover:scale-110 transition" style="background:{{ $hex }}" title="{{ $hex }}"></button>
@endforeach
</div>
</div></div>
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" onclick="closeCategoryModal()" class="px-4 py-2 bg-white/5 border border-white/10 text-gray-300 rounded-lg font-medium hover:bg-white/10 transition text-sm">Batal</button>
<button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-500 transition text-sm">Simpan</button>
</div>
</form></div></div>

<!-- Recurring Transaction Modal -->
<div id="recurringModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm modal-layer hidden items-center justify-center z-50 p-4">
<div class="glass-card w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
<div class="px-6 py-4 border-b border-white/10 flex justify-between items-center">
<h3 id="recurringModalLabel" class="text-lg font-bold text-white">Tambah Transaksi Rutin</h3>
<button onclick="closeRecurringModal()" class="text-gray-400 hover:text-white transition">✕</button>
</div>
<form id="recurringForm" method="POST" class="p-6">
<div class="space-y-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Judul</label>
<input type="text" name="title" id="recurring_title" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" placeholder="Contoh: Gaji, Sewa Kos"></div>
<div class="grid grid-cols-2 gap-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Tipe</label>
<select name="type" id="recurring_type" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"><option value="income" class="bg-gray-900">Pemasukan</option><option value="expense" class="bg-gray-900">Pengeluaran</option></select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Kategori</label>
<input type="text" name="category" id="recurring_category" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
</div>
@if($accounts->isNotEmpty())
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Rekening</label>
<select name="account_id" id="recurring_account_id" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
<option value="" class="bg-gray-900">Tanpa rekening</option>
@foreach($accounts as $acc)
<option value="{{ $acc->id }}" class="account-balance-opt bg-gray-900" data-full="{{ $acc->name }} (Rp {{ number_format($acc->balance, 0, ',', '.') }})" data-masked="{{ $acc->name }} (Rp ••••••)">{{ $acc->name }} (Rp {{ number_format($acc->balance, 0, ',', '.') }})</option>
@endforeach
</select></div>
@endif
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Jumlah (Rp)</label>
<input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="15" name="amount" id="recurring_amount" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" placeholder="0" title="Maksimal 15 digit (Rp 999.999.999.999.999)" oninput="sanitizeAmountInput(this)"></div>
<div class="grid grid-cols-2 gap-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Frekuensi</label>
<select name="frequency" id="recurring_frequency" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white">
<option value="daily" class="bg-gray-900">Harian</option>
<option value="weekly" class="bg-gray-900">Mingguan</option>
<option value="monthly" selected class="bg-gray-900">Bulanan</option>
<option value="yearly" class="bg-gray-900">Tahunan</option>
</select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Interval</label>
<input type="number" name="interval_value" id="recurring_interval" value="1" min="1" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
</div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Tanggal Mulai</label>
<input type="date" name="next_date" id="recurring_next_date" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" value="{{ date('Y-m-d') }}"></div>
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" onclick="closeRecurringModal()" class="px-4 py-2 bg-white/5 border border-white/10 text-gray-300 rounded-lg font-medium hover:bg-white/10 transition text-sm">Batal</button>
<button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-500 transition text-sm">Simpan</button>
</div>
</form></div></div>

<!-- Data Reset Modal -->
<div id="resetModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm modal-layer hidden items-center justify-center z-50 p-3">
<div class="glass-card w-full max-w-md max-h-[90vh] overflow-y-auto rounded-2xl shadow-2xl border border-rose-500/25">
<div class="px-5 py-3.5 border-b border-white/10 flex justify-between items-center">
<h3 class="text-base font-bold text-rose-400">Reset Data Keuangan</h3>
<button type="button" onclick="closeResetModal()" class="text-gray-400 hover:text-white transition">✕</button>
</div>
<form id="resetForm" method="POST" action="{{ route('data.reset') }}" class="p-5">@csrf
<div class="bg-rose-500/10 border border-rose-500/20 rounded-xl px-3 py-2.5 mb-3.5 flex items-center justify-between gap-2">
<p class="text-xs text-rose-300">Data terhapus permanen.</p>
<a href="{{ route('export.csv') }}" class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 bg-white/10 hover:bg-white/15 text-white rounded-lg text-xs font-medium transition">
<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
Backup CSV
</a>
</div>
<div class="flex items-center justify-between mb-2">
<span class="text-xs font-semibold text-gray-300">Pilih Data yang Di-reset</span>
<button type="button" onclick="toggleAllResetScopes()" id="toggleResetScopesBtn" class="text-xs text-indigo-400 hover:text-indigo-300 font-medium">Pilih Semua</button>
</div>
<div class="grid grid-cols-2 gap-2 mb-4">
<label class="flex items-center gap-2 p-2.5 bg-white/5 rounded-lg cursor-pointer hover:bg-white/10 transition">
<input type="checkbox" name="scopes[]" value="transactions" checked class="reset-scope h-4 w-4 rounded bg-white/5 border-white/20 text-rose-500 focus:ring-rose-500" onchange="updateResetSubmitState()">
<span class="text-xs font-medium text-white">Transaksi</span>
</label>
<label class="flex items-center gap-2 p-2.5 bg-white/5 rounded-lg cursor-pointer hover:bg-white/10 transition">
<input type="checkbox" name="scopes[]" value="zero_balances" checked class="reset-scope h-4 w-4 rounded bg-white/5 border-white/20 text-rose-500 focus:ring-rose-500" onchange="updateResetSubmitState()">
<span class="text-xs font-medium text-white">Nolkan Saldo</span>
</label>
<label class="flex items-center gap-2 p-2.5 bg-white/5 rounded-lg cursor-pointer hover:bg-white/10 transition">
<input type="checkbox" name="scopes[]" value="budgets" class="reset-scope h-4 w-4 rounded bg-white/5 border-white/20 text-rose-500 focus:ring-rose-500" onchange="updateResetSubmitState()">
<span class="text-xs font-medium text-white">Anggaran</span>
</label>
<label class="flex items-center gap-2 p-2.5 bg-white/5 rounded-lg cursor-pointer hover:bg-white/10 transition">
<input type="checkbox" name="scopes[]" value="recurring" class="reset-scope h-4 w-4 rounded bg-white/5 border-white/20 text-rose-500 focus:ring-rose-500" onchange="updateResetSubmitState()">
<span class="text-xs font-medium text-white">Transaksi Rutin</span>
</label>
<label class="flex items-center gap-2 p-2.5 bg-white/5 rounded-lg cursor-pointer hover:bg-white/10 transition">
<input type="checkbox" name="scopes[]" value="accounts" class="reset-scope h-4 w-4 rounded bg-white/5 border-white/20 text-rose-500 focus:ring-rose-500" onchange="updateResetSubmitState()">
<span class="text-xs font-medium text-white">Rekening</span>
</label>
<label class="flex items-center gap-2 p-2.5 bg-white/5 rounded-lg cursor-pointer hover:bg-white/10 transition">
<input type="checkbox" name="scopes[]" value="categories" class="reset-scope h-4 w-4 rounded bg-white/5 border-white/20 text-rose-500 focus:ring-rose-500" onchange="updateResetSubmitState()">
<span class="text-xs font-medium text-white">Kategori</span>
</label>
</div>
<div>
<label class="block text-xs font-semibold text-gray-300 mb-1">Ketik <span class="text-rose-400 font-bold">RESET</span> untuk konfirmasi</label>
<input type="text" name="confirm_text" id="reset_confirm_text" autocomplete="off" placeholder="Ketik RESET" oninput="updateResetSubmitState()" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white placeholder-gray-500">
</div>
<div class="mt-4 flex justify-end gap-2.5">
<button type="button" onclick="closeResetModal()" class="px-3.5 py-2 bg-white/5 border border-white/10 text-gray-300 rounded-lg font-medium hover:bg-white/10 transition text-xs">Batal</button>
<button type="submit" id="resetSubmitBtn" disabled class="px-3.5 py-2 bg-rose-600 text-white rounded-lg font-semibold hover:bg-rose-500 disabled:opacity-40 disabled:cursor-not-allowed transition text-xs">Reset Sekarang</button>
</div>
</form></div></div>

<script>
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function sanitizeAmountInput(el){el.value=el.value.replace(/[^0-9]/g,'').slice(0,15);}
function saveForm(url,method,body){
return fetch(url,{method:method,headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:JSON.stringify(body)})
.then(async r=>{
if(r.ok){location.reload();return;}
let msg='Gagal menyimpan data.';
try{const d=await r.json();if(d.errors){msg=Object.values(d.errors).flat().join('\n');}else if(d.message){msg=d.message;}}catch(e){}
alert(msg);
})
.catch(()=>alert('Terjadi kesalahan jaringan. Silakan coba lagi.'));
}
function deleteItem(url,onSuccess){
return fetch(url,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}})
.then(async r=>{if(r.ok){onSuccess();return;}let msg='Gagal menghapus data.';try{const d=await r.json();if(d.message)msg=d.message;}catch(e){}alert(msg);})
.catch(()=>alert('Terjadi kesalahan jaringan. Silakan coba lagi.'));
}
// Edit Modal
function openEditModal(id,title,type,category,amount,date,accountId){
document.getElementById('editForm').action='/transactions/'+id;
document.getElementById('edit_title').value=title;
document.getElementById('edit_type').value=type;
document.getElementById('edit_category').value=category||'';
document.getElementById('edit_amount').value=amount;
document.getElementById('edit_date').value=date;
const accSel=document.getElementById('edit_account_id');
if(accSel)accSel.value=accountId||'';
document.getElementById('editModal').classList.remove('hidden');
}
function closeEditModal(){document.getElementById('editModal').classList.add('hidden')}
document.getElementById('editModal').addEventListener('click',function(e){if(e.target===this)closeEditModal()});

// Budget Modal
let editingBudgetId = null;
function openBudgetModal(id){
loadCategories().then(()=>{
if(id){fetch('/budgets',{headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}}).then(r=>r.json()).then(data=>{
const b=data.budgets.find(b=>b.id===id);
if(!b)return;
document.getElementById('budget_category_id').value=b.category_id||'';
document.getElementById('budget_amount').value=b.amount;
document.getElementById('budget_period').value=b.period;
document.getElementById('budget_month').value=b.month||new Date().getMonth()+1;
document.getElementById('budgetModalLabel').textContent='Edit Anggaran';
document.getElementById('budget_month_wrapper').classList.toggle('hidden',b.period!=='monthly');
editingBudgetId=id;
});}else{
document.getElementById('budgetModalLabel').textContent='Tambah Anggaran';
editingBudgetId=null;
document.getElementById('budget_category_id').value='';
document.getElementById('budget_amount').value='';
document.getElementById('budget_period').value='monthly';
document.getElementById('budget_month').value=new Date().getMonth()+1;
document.getElementById('budget_month_wrapper').classList.remove('hidden');
}
document.getElementById('budgetModal').classList.remove('hidden');
});
}
function deleteBudget(id){
if(!confirm('Hapus anggaran ini?'))return;
deleteItem('/budgets/'+id,()=>location.reload());
}
function closeBudgetModal(){document.getElementById('budgetModal').classList.add('hidden')}
document.getElementById('budgetModal').addEventListener('click',function(e){if(e.target===this)closeBudgetModal()});
document.getElementById('budgetForm').addEventListener('submit',function(e){
e.preventDefault();
const f=this;
const url=editingBudgetId?'/budgets/'+editingBudgetId:'{{ route("budgets.store") }}';
const method=editingBudgetId?'PUT':'POST';
saveForm(url,method,{category_id:f.category_id.value||null,amount:f.amount.value,period:f.period.value,month:f.month.value,year:f.year.value});
});

function loadCategories(){
return fetch('/categories',{headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}})
.then(r=>r.json()).then(data=>{
const sel=document.getElementById('budget_category_id');
const existing=sel.querySelectorAll('option:not([value=""])');
existing.forEach(o=>o.remove());
data.categories.forEach(c=>{
const o=document.createElement('option');
o.value=c.id;o.textContent=c.name;o.className='bg-gray-900';
sel.appendChild(o);
});
});
}

// Account Modal
let editingAccountId = null;
function openAccountModal(id,name,type,balance){
if(id){
document.getElementById('accountModalLabel').textContent='Edit Rekening';
editingAccountId=id;
document.getElementById('account_name').value=name;
document.getElementById('account_type').value=type;
document.getElementById('account_balance').value=balance;
}else{
document.getElementById('accountModalLabel').textContent='Tambah Rekening';
editingAccountId=null;
document.getElementById('account_name').value='';
document.getElementById('account_type').value='cash';
document.getElementById('account_balance').value='';
}
document.getElementById('accountModal').classList.remove('hidden');
}
function deleteAccount(id){
if(!confirm('Hapus rekening ini? Semua transaksi terkait tetap tersimpan.'))return;
deleteItem('/accounts/'+id,()=>location.reload());
}
function closeAccountModal(){document.getElementById('accountModal').classList.add('hidden')}
document.getElementById('accountModal').addEventListener('click',function(e){if(e.target===this)closeAccountModal()});
document.getElementById('accountForm').addEventListener('submit',function(e){
e.preventDefault();
const f=this;
const url=editingAccountId?'/accounts/'+editingAccountId:'{{ route("accounts.store") }}';
const method=editingAccountId?'PUT':'POST';
saveForm(url,method,{name:f.name.value,type:f.type.value,balance:f.balance.value});
});

// Recurring Modal
let editingRecurringId = null;
function openRecurringModal(id){
if(id){
fetch('{{ route("recurring.index") }}',{headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}})
.then(r=>r.json()).then(data=>{
const r=data.recurring_transactions.find(x=>x.id===id);
if(!r)return;
document.getElementById('recurringModalLabel').textContent='Edit Transaksi Rutin';
editingRecurringId=id;
document.getElementById('recurring_title').value=r.title;
document.getElementById('recurring_type').value=r.type;
document.getElementById('recurring_category').value=r.category||'';
document.getElementById('recurring_amount').value=r.amount;
document.getElementById('recurring_frequency').value=r.frequency;
document.getElementById('recurring_interval').value=r.interval_value;
document.getElementById('recurring_next_date').value=(r.next_date||'').slice(0,10);
const recAcc=document.getElementById('recurring_account_id');
if(recAcc)recAcc.value=r.account_id||'';
document.getElementById('recurringModal').classList.remove('hidden');
});
}else{
document.getElementById('recurringModalLabel').textContent='Tambah Transaksi Rutin';
editingRecurringId=null;
document.getElementById('recurring_title').value='';
document.getElementById('recurring_type').value='expense';
document.getElementById('recurring_category').value='';
document.getElementById('recurring_amount').value='';
document.getElementById('recurring_frequency').value='monthly';
document.getElementById('recurring_interval').value='1';
document.getElementById('recurring_next_date').value=new Date().toISOString().split('T')[0];
const recAcc=document.getElementById('recurring_account_id');
if(recAcc)recAcc.value='';
document.getElementById('recurringModal').classList.remove('hidden');
}
}
function deleteRecurring(id){
if(!confirm('Hapus transaksi rutin ini?'))return;
deleteItem('/recurring-transactions/'+id,()=>location.reload());
}
function closeRecurringModal(){document.getElementById('recurringModal').classList.add('hidden')}
document.getElementById('recurringModal').addEventListener('click',function(e){if(e.target===this)closeRecurringModal()});
document.getElementById('recurringForm').addEventListener('submit',function(e){
e.preventDefault();
const f=this;
const url=editingRecurringId?'/recurring-transactions/'+editingRecurringId:'{{ route("recurring.store") }}';
const method=editingRecurringId?'PUT':'POST';
const accEl=document.getElementById('recurring_account_id');
saveForm(url,method,{account_id:accEl&&accEl.value?accEl.value:null,title:f.title.value,type:f.type.value,category:f.category.value,amount:f.amount.value,frequency:f.frequency.value,interval_value:f.interval_value.value,next_date:f.next_date.value});
});

// Category Modal
let editingCategoryId = null;
function openCategoryModal(id,name,type,color){
if(id){
document.getElementById('categoryModalLabel').textContent='Edit Kategori';
editingCategoryId=id;
document.getElementById('category_name').value=name;
document.getElementById('category_type').value=type;
document.getElementById('category_color').value=color||'#6366f1';
}else{
document.getElementById('categoryModalLabel').textContent='Tambah Kategori';
editingCategoryId=null;
document.getElementById('category_name').value='';
document.getElementById('category_type').value='expense';
document.getElementById('category_color').value='#6366f1';
}
document.getElementById('categoryModal').classList.remove('hidden');
}
function deleteCategory(id){
if(!confirm('Hapus kategori ini?'))return;
deleteItem('/categories/'+id,()=>location.reload());
}
function closeCategoryModal(){document.getElementById('categoryModal').classList.add('hidden')}
document.getElementById('categoryModal').addEventListener('click',function(e){if(e.target===this)closeCategoryModal()});
document.getElementById('categoryForm').addEventListener('submit',function(e){
e.preventDefault();
const f=this;
const url=editingCategoryId?'/categories/'+editingCategoryId:'{{ route("categories.store") }}';
const method=editingCategoryId?'PUT':'POST';
saveForm(url,method,{name:f.name.value,type:f.type.value,color:f.color.value});
});

// Data Reset Modal
function openResetModal(){
document.getElementById('reset_confirm_text').value='';
updateResetSubmitState();
document.getElementById('resetModal').classList.remove('hidden');
}
function closeResetModal(){document.getElementById('resetModal').classList.add('hidden');}
function updateResetSubmitState(){
const txt=(document.getElementById('reset_confirm_text')?.value||'').trim();
const checked=document.querySelectorAll('.reset-scope:checked').length;
const btn=document.getElementById('resetSubmitBtn');
if(btn)btn.disabled=!(txt==='RESET'&&checked>0);
const allBoxes=document.querySelectorAll('.reset-scope');
const toggleBtn=document.getElementById('toggleResetScopesBtn');
if(toggleBtn)toggleBtn.textContent=(checked===allBoxes.length)?'Batal Pilih':'Pilih Semua';
}
function toggleAllResetScopes(){
const boxes=document.querySelectorAll('.reset-scope');
const allChecked=Array.from(boxes).every(b=>b.checked);
boxes.forEach(b=>b.checked=!allChecked);
updateResetSubmitState();
}
document.getElementById('resetModal').addEventListener('click',function(e){if(e.target===this)closeResetModal();});

// Section navigation
function openSection(section){
if(section==='budget') document.getElementById('budgetSection')?.scrollIntoView({behavior:'smooth'});
if(section==='accounts') document.getElementById('accountsSection')?.scrollIntoView({behavior:'smooth'});
if(section==='categories') document.getElementById('categoriesSection')?.scrollIntoView({behavior:'smooth'});
if(section==='recurring'){document.getElementById('recurringSection')?.scrollIntoView({behavior:'smooth'});loadRecurring();}
}

// Load Recurring Transactions
function loadRecurring(){
const list=document.getElementById('recurringList');
list.innerHTML='<div class="text-center py-6 text-slate-400 text-sm">Memuat...</div>';
fetch('{{ route("recurring.index") }}',{headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}})
.then(r=>r.json()).then(data=>{
if(data.recurring_transactions&&data.recurring_transactions.length>0){
let html='<div class="space-y-3">';
data.recurring_transactions.forEach(r=>{
const sign=r.type==='income'?'+':'-';
const color=r.type==='income'?'text-emerald-400':'text-rose-400';
html+=`<div class="flex items-center justify-between gap-3 p-3 bg-white/5 rounded-xl">
<div class="flex items-center gap-3 min-w-0 flex-1">
<div class="p-2 rounded-lg shrink-0 ${r.type==='income'?'bg-emerald-500/15 text-emerald-400':'bg-rose-500/15 text-rose-400'}">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
</div>
<div class="min-w-0"><p class="text-sm font-medium text-white truncate">${esc(r.title)}</p>
<p class="text-xs text-slate-400 truncate">Setiap ${r.frequency==='daily'?'hari':r.frequency==='weekly'?'minggu':r.frequency==='monthly'?'bulan':'tahun'} · ${esc(r.category||'General')}${r.account?' · '+esc(r.account.name):''} · ${esc((r.next_date||'').slice(0,10))}</p></div>
</div>
<div class="flex items-center gap-2 shrink-0 max-w-[50%]">
<span class="text-sm font-semibold ${color} amount-wrap text-right"><span class="sensitive-val">${sign} Rp ${Number(r.amount).toLocaleString('id-ID')}</span><span class="sensitive-mask" aria-hidden="true">${sign} Rp ••••••</span></span>
<button type="button" onclick="openRecurringModal(${r.id})" aria-label="Edit transaksi rutin ${esc(r.title)}" class="p-1.5 text-emerald-400 hover:text-emerald-300 transition shrink-0" title="Edit">✎</button>
<button type="button" onclick="deleteRecurring(${r.id})" aria-label="Hapus transaksi rutin ${esc(r.title)}" class="p-1.5 text-rose-400 hover:text-rose-300 transition shrink-0" title="Hapus">✕</button>
</div>
</div>`;
});
html+='</div>';
list.innerHTML=html;
}else{
list.innerHTML='<div class="text-center py-6 text-slate-400 text-sm">Belum ada transaksi rutin. <button onclick="openRecurringModal()" class="text-emerald-400 hover:underline">Tambah</button></div>';
}
});
}

// AI Advisor
function fmtRp(n,suffix=''){const v='Rp '+Number(n||0).toLocaleString('id-ID')+suffix;return `<span class="sensitive-val">${v}</span><span class="sensitive-mask" aria-hidden="true">Rp ••••••${suffix}</span>`;}
function renderAiMetrics(m){
const box=document.getElementById('aiMetrics');
if(!m){box.classList.add('hidden');return;}
const colorMap={
emerald:{bar:'bg-emerald-500',text:'text-emerald-400',badge:'bg-emerald-500/15 text-emerald-300 border-emerald-500/25'},
indigo:{bar:'bg-indigo-500',text:'text-indigo-400',badge:'bg-indigo-500/15 text-indigo-300 border-indigo-500/25'},
amber:{bar:'bg-amber-500',text:'text-amber-400',badge:'bg-amber-500/15 text-amber-300 border-amber-500/25'},
rose:{bar:'bg-rose-500',text:'text-rose-400',badge:'bg-rose-500/15 text-rose-300 border-rose-500/25'},
slate:{bar:'bg-gray-500',text:'text-gray-400',badge:'bg-white/10 text-gray-300 border-white/15'}
};
const c=colorMap[m.health_color]||colorMap.indigo;
const trendHtml=m.expense_change_pct===null
?'<span class="text-gray-400">Belum ada pembanding</span>'
:(m.expense_change_pct<=0
?`<span class="text-emerald-400">▼ ${Math.abs(m.expense_change_pct)}% lebih hemat</span>`
:`<span class="text-rose-400">▲ ${m.expense_change_pct}% naik</span>`);
const projColor=m.projected_end_balance>=0?'text-emerald-400':'text-rose-400';
let budgetHtml='<span class="text-gray-400">Belum diatur</span>';
if(m.budget_total>0){
if(m.over_budget_count>0)budgetHtml=`<span class="text-rose-400">${m.over_budget_count} Over Limit</span>`;
else if(m.near_budget_count>0)budgetHtml=`<span class="text-amber-400">${m.near_budget_count} Hampir Penuh</span>`;
else budgetHtml='<span class="text-emerald-400">Semua Aman</span>';
}
box.innerHTML=`
<div class="bg-white/5 border border-white/10 rounded-xl p-4">
<div class="flex items-center justify-between gap-2 mb-2">
<div>
<p class="text-xs text-gray-400 font-medium">Financial Health Score</p>
<div class="flex items-baseline gap-2 mt-0.5">
<span class="text-2xl font-bold ${c.text}">${m.health_score}</span>
<span class="text-xs text-slate-400">/ 100</span>
<span class="text-xs font-medium px-2 py-0.5 rounded-full border ${c.badge}">${esc(m.health_label)}</span>
</div>
</div>
<div class="text-right">
<p class="text-xs text-gray-400">Savings Rate</p>
<p class="text-base font-bold ${m.savings_rate>=20?'text-emerald-400':m.savings_rate>0?'text-amber-400':'text-rose-400'}">${m.savings_rate}%</p>
</div>
</div>
<div class="budget-bar"><div class="budget-bar-fill ${c.bar}" style="width:${Math.min(100,Math.max(0,m.health_score))}%"></div></div>
</div>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
<div class="bg-white/5 border border-white/10 rounded-xl p-3">
<p class="text-[11px] text-gray-400 mb-1">Tren vs Bulan Lalu</p>
<p class="text-xs font-semibold">${trendHtml}</p>
</div>
<div class="bg-white/5 border border-white/10 rounded-xl p-3">
<p class="text-[11px] text-gray-400 mb-1">Burn Rate Harian</p>
<p class="text-xs font-semibold text-white amount-wrap">${fmtRp(m.daily_burn_rate,'/hr')}</p>
</div>
<div class="bg-white/5 border border-white/10 rounded-xl p-3">
<p class="text-[11px] text-gray-400 mb-1">Proyeksi Akhir Bln</p>
<p class="text-xs font-semibold amount-wrap ${projColor}">${fmtRp(m.projected_end_balance)}</p>
</div>
<div class="bg-white/5 border border-white/10 rounded-xl p-3">
<p class="text-[11px] text-gray-400 mb-1">Status Anggaran</p>
<p class="text-xs font-semibold">${budgetHtml}</p>
</div>
</div>`;
box.classList.remove('hidden');
}
function analyzeFinance(){
const btn=document.getElementById('aiBtn');
const loading=document.getElementById('aiLoading');
const result=document.getElementById('aiResult');
const metricsBox=document.getElementById('aiMetrics');
const badge=document.getElementById('aiModeBadge');
btn.disabled=true;
document.getElementById('aiBtnText').textContent='Menganalisis...';
loading.classList.remove('hidden');
result.classList.add('hidden');
metricsBox.classList.add('hidden');
fetch('/ai-advisor',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}})
.then(r=>r.json()).then(async data=>{
loading.classList.add('hidden');
if(badge&&data.mode){
if(data.mode==='gemini'){badge.textContent='✨ Gemini AI';badge.className='text-xs font-medium text-indigo-300 bg-indigo-500/15 border border-indigo-500/25 px-2.5 py-1 rounded-full';}
else{badge.textContent='⚡ Smart Analyzer';badge.className='text-xs font-medium text-emerald-300 bg-emerald-500/15 border border-emerald-500/25 px-2.5 py-1 rounded-full';}
}
renderAiMetrics(data.metrics);
result.classList.remove('hidden');
if(typeof window.renderAiMarkdown==='function'){result.innerHTML=await window.renderAiMarkdown(data.response||'No response');}
else{result.textContent=data.response||'No response';}
btn.disabled=false;
document.getElementById('aiBtnText').textContent='Analisis Ulang';
}).catch(err=>{
loading.classList.add('hidden');
result.classList.remove('hidden');
result.textContent='Gagal menganalisis. Coba lagi nanti.';
btn.disabled=false;
document.getElementById('aiBtnText').textContent='Coba Lagi';
});
}

// Theme & Privacy toggle + live chart sync
let financeChartInstance = null;
let pieChartInstance = null;
function isPrivacyHidden(){return document.documentElement.classList.contains('hide-amounts');}
function applyPrivacyToDynamicElements(){
const hidden=isPrivacyHidden();
const btn=document.getElementById('privacyToggleBtn');
if(btn)btn.setAttribute('aria-pressed',hidden?'true':'false');
document.querySelectorAll('.account-balance-opt').forEach(opt=>{
opt.textContent=hidden?(opt.dataset.masked||opt.textContent):(opt.dataset.full||opt.textContent);
});
if(financeChartInstance)financeChartInstance.update('none');
if(pieChartInstance)pieChartInstance.update('none');
}
function togglePrivacy(){
const hidden=document.documentElement.classList.toggle('hide-amounts');
localStorage.setItem('hide_amounts',hidden?'1':'0');
applyPrivacyToDynamicElements();
}
function applyChartTheme(){
if(!financeChartInstance)return;
const isLight=document.documentElement.classList.contains('light');
const tickColor=isLight?'#64748b':'#6b7280';
const legendColor=isLight?'#475569':'#9ca3af';
const gridColor=isLight?'rgba(15,23,42,0.06)':'rgba(255,255,255,0.05)';
const pointBg=isLight?'#ffffff':'#0b0f19';
financeChartInstance.options.plugins.legend.labels.color=legendColor;
financeChartInstance.options.scales.x.ticks.color=tickColor;
financeChartInstance.options.scales.y.ticks.color=tickColor;
financeChartInstance.options.scales.y.grid.color=gridColor;
financeChartInstance.data.datasets.forEach(d=>d.pointBackgroundColor=pointBg);
financeChartInstance.update('none');
}
function toggleTheme(){
const isLight=document.documentElement.classList.toggle('light');
localStorage.setItem('theme',isLight?'light':'dark');
applyChartTheme();
}

// Initialize charts lazily (keeps initial mobile JS & TBT ultra-low)
document.addEventListener('DOMContentLoaded',function(){
applyPrivacyToDynamicElements();
const flash=document.getElementById('flashSuccess');
if(flash)setTimeout(()=>flash.remove(),4000);

let chartsInitialized=false;
async function initCharts(){
if(chartsInitialized||typeof window.loadChartJs!=='function')return;
chartsInitialized=true;
const ChartClass=await window.loadChartJs();
const anim=window.innerWidth<768?false:{duration:280};
const isLightInit=document.documentElement.classList.contains('light');

const financeCanvas=document.getElementById('financeChart');
if(financeCanvas){
const ctx=financeCanvas.getContext('2d');
const labels=@json($chartLabels);
const incomeData=@json($chartIncome);
const expenseData=@json($chartExpense);
const ig=ctx.createLinearGradient(0,0,0,400);
ig.addColorStop(0,'rgba(16,185,129,0.28)');ig.addColorStop(1,'rgba(16,185,129,0)');
const eg=ctx.createLinearGradient(0,0,0,400);
eg.addColorStop(0,'rgba(244,63,94,0.28)');eg.addColorStop(1,'rgba(244,63,94,0)');
financeChartInstance=new ChartClass(ctx,{type:'line',data:{labels:labels,datasets:[
{label:'Pemasukan',data:incomeData,borderColor:'#10b981',backgroundColor:ig,borderWidth:2,pointBackgroundColor:isLightInit?'#ffffff':'#0b0f19',pointBorderColor:'#10b981',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6,fill:true,tension:0.4},
{label:'Pengeluaran',data:expenseData,borderColor:'#f43f5e',backgroundColor:eg,borderWidth:2,pointBackgroundColor:isLightInit?'#ffffff':'#0b0f19',pointBorderColor:'#f43f5e',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6,fill:true,tension:0.4}
]},options:{animation:anim,responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{usePointStyle:true,boxWidth:8,color:isLightInit?'#475569':'#9ca3af',font:{family:"'Inter',sans-serif",size:12}}},tooltip:{backgroundColor:'rgba(15,23,42,0.96)',titleColor:'#fff',bodyColor:'#d1d5db',borderColor:'rgba(255,255,255,0.1)',borderWidth:1,padding:10,boxPadding:4,usePointStyle:true,callbacks:{label:function(c){let l=c.dataset.label||'';if(l)l+=': ';if(isPrivacyHidden())return l+'Rp ••••••';if(c.parsed.y!==null)l+=new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(c.parsed.y);return l}}}},scales:{x:{grid:{display:false},ticks:{color:isLightInit?'#64748b':'#6b7280',font:{family:"'Inter',sans-serif",size:11}}},y:{grid:{borderDash:[4,4],color:isLightInit?'rgba(15,23,42,0.06)':'rgba(255,255,255,0.05)'},ticks:{color:isLightInit?'#64748b':'#6b7280',font:{family:"'Inter',sans-serif",size:11},callback:function(v){if(isPrivacyHidden())return '•••';if(v>=1000000000000)return(v/1000000000000)+'T';if(v>=1000000000)return(v/1000000000)+'B';if(v>=1000000)return(v/1000000)+'M';if(v>=1000)return(v/1000)+'K';return v}}}},interaction:{mode:'index',intersect:false}}});
}

@if($pieData->isNotEmpty())
const pieCanvas=document.getElementById('pieChart');
if(pieCanvas){
const pieCtx=pieCanvas.getContext('2d');
const pieColors=['#10b981','#3b82f6','#f43f5e','#f59e0b','#8b5cf6','#ec4899','#14b8a6','#f97316'];
pieChartInstance=new ChartClass(pieCtx,{type:'doughnut',data:{labels:@json($pieLabels),datasets:[{data:@json($pieData),backgroundColor:pieColors.slice(0,@json($pieLabels->count())),borderWidth:0}]},options:{animation:anim,responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{backgroundColor:'rgba(15,23,42,0.96)',titleColor:'#fff',bodyColor:'#d1d5db',borderColor:'rgba(255,255,255,0.1)',borderWidth:1,padding:10,callbacks:{label:function(c){if(isPrivacyHidden())return 'Rp ••••••';return'Rp '+Number(c.parsed).toLocaleString('id-ID');}}}}}});
}
@endif
}

const chartEl=document.getElementById('financeChart');
if(chartEl&&'IntersectionObserver' in window){
const obs=new IntersectionObserver((entries)=>{
if(entries.some(e=>e.isIntersecting)){obs.disconnect();initCharts();}
},{rootMargin:'120px'});
obs.observe(chartEl);
}else{
setTimeout(initCharts,100);
}
});
</script>
</body>
</html>
