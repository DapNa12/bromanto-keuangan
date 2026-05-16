<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Bromanto Keuangan</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<style>
body{font-family:'Inter',sans-serif;background:#0a0a1a}
.glass{background:rgba(255,255,255,0.04);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,0.06)}
.glass-card{background:rgba(255,255,255,0.04);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,0.06);box-shadow:0 8px 32px rgba(0,0,0,0.3)}
.glass-card:hover{border-color:rgba(255,255,255,0.1);box-shadow:0 8px 32px rgba(0,0,0,0.4)}
.glow-indigo{box-shadow:0 0 30px rgba(99,102,241,0.15)}
.glow-emerald{box-shadow:0 0 30px rgba(16,185,129,0.15)}
.glow-rose{box-shadow:0 0 30px rgba(244,63,94,0.15)}
.glow-input:focus{box-shadow:0 0 20px rgba(99,102,241,0.25);border-color:rgba(99,102,241,0.5)!important}
.gradient-text{background:linear-gradient(135deg,#818cf8,#a78bfa);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@keyframes pulse-glow{0%,100%{opacity:.4}50%{opacity:.8}}
.float-anim{animation:float 4s ease-in-out infinite}
.typing-dot{animation:pulse-glow 1.4s ease-in-out infinite}
.typing-dot:nth-child(2){animation-delay:.2s}
.typing-dot:nth-child(3){animation-delay:.4s}
#editModal{transition:opacity .3s ease}
#editModal.hidden{display:none;opacity:0}
#editModal:not(.hidden){display:flex;opacity:1}
.ai-response p{margin-bottom:0.5rem}
.ai-response strong{color:#a78bfa}
</style>
</head>
<body class="text-gray-200 min-h-screen">
<!-- Background orbs -->
<div class="fixed inset-0 pointer-events-none overflow-hidden">
<div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl"></div>
<div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-3xl"></div>
</div>

<!-- Navbar -->
<nav class="glass sticky top-0 z-50 px-6 py-4 flex justify-between items-center mb-8">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25 float-anim">
<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
</div>
<span class="text-xl font-bold gradient-text">Bromanto Keuangan</span>
</div>
<div class="flex items-center gap-4">
<span class="text-sm font-medium text-gray-400 hidden sm:block">{{ Auth::user()->name }}</span>
<form method="POST" action="{{ route('logout') }}">@csrf
<button type="submit" class="px-4 py-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg font-medium hover:bg-red-500/20 transition text-sm">Logout</button>
</form>
</div>
</nav>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 relative z-10">
@if(session('success'))
<div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl mb-8 flex items-center gap-3">
<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
<p class="font-medium text-sm">{{ session('success') }}</p>
</div>
@endif
@if($errors->any())
<div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl mb-8">
<ul class="list-disc pl-5 text-sm font-medium">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
<div class="glass-card rounded-2xl p-6 glow-indigo transition-all duration-300">
<div class="flex items-center gap-4">
<div class="p-3 bg-indigo-500/15 text-indigo-400 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg></div>
<div><p class="text-sm font-medium text-gray-400 mb-1">Total Saldo</p><h3 class="text-2xl font-bold text-white">Rp {{ number_format($balance, 0, ',', '.') }}</h3></div>
</div></div>
<div class="glass-card rounded-2xl p-6 glow-emerald transition-all duration-300">
<div class="flex items-center gap-4">
<div class="p-3 bg-emerald-500/15 text-emerald-400 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div>
<div><p class="text-sm font-medium text-gray-400 mb-1">Total Pendapatan</p><h3 class="text-2xl font-bold text-emerald-400">Rp {{ number_format($income, 0, ',', '.') }}</h3></div>
</div></div>
<div class="glass-card rounded-2xl p-6 glow-rose transition-all duration-300">
<div class="flex items-center gap-4">
<div class="p-3 bg-rose-500/15 text-rose-400 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg></div>
<div><p class="text-sm font-medium text-gray-400 mb-1">Total Pengeluaran</p><h3 class="text-2xl font-bold text-rose-400">Rp {{ number_format($expense, 0, ',', '.') }}</h3></div>
</div></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2 space-y-8">

<!-- Chart -->
<div class="glass-card rounded-2xl p-6">
<div class="flex justify-between items-center mb-6">
<h2 class="text-lg font-bold text-white"> Ringkasan Keuangan ({{ date('Y') }})</h2>
<a href="{{ route('export.pdf') }}?month={{ date('m') }}&year={{ date('Y') }}" class="flex items-center gap-2 px-4 py-2 bg-emerald-500/15 text-emerald-400 border border-emerald-500/20 rounded-lg font-medium hover:bg-emerald-500/25 transition text-sm">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
Export PDF
</a>
</div>
<div class="relative h-72 w-full"><canvas id="financeChart"></canvas></div>
</div>

<!-- AI Financial Advisor -->
<div class="glass-card rounded-2xl p-6 border-indigo-500/20">
<div class="flex items-center justify-between mb-4">
<h2 class="text-lg font-bold text-white flex items-center gap-2"> AI Financial Advisor</h2>
<span class="text-xs text-gray-500 bg-white/5 px-2 py-1 rounded-full">Powered by Gemini</span>
</div>
<p class="text-gray-400 text-sm mb-4">Dapatkan analisis keuangan & saran personal dari AI berdasarkan data transaksimu.</p>
<button onclick="analyzeFinance()" id="aiBtn" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold py-3 rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transition-all duration-300 flex items-center justify-center gap-2">
<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
<span id="aiBtnText">Analisis Keuangan Saya</span>
</button>
<div id="aiLoading" class="hidden mt-4 flex items-center gap-2 text-gray-400">
<div class="flex gap-1"><div class="w-2 h-2 bg-indigo-400 rounded-full typing-dot"></div><div class="w-2 h-2 bg-indigo-400 rounded-full typing-dot"></div><div class="w-2 h-2 bg-indigo-400 rounded-full typing-dot"></div></div>
<span class="text-sm">AI sedang menganalisis data keuanganmu...</span>
</div>
<div id="aiResult" class="hidden mt-4 bg-white/5 border border-white/10 rounded-xl p-5 ai-response text-sm text-gray-300 leading-relaxed whitespace-pre-line"></div>
</div>

<!-- Transaction Table -->
<div class="glass-card rounded-2xl p-6">
<h2 class="text-lg font-bold text-white mb-6"> Transaksi Terbaru</h2>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead><tr class="text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-white/10">
<th class="pb-3 px-2">Date</th><th class="pb-3 px-2">Description</th><th class="pb-3 px-2">Category</th><th class="pb-3 px-2 text-right">Jumlah</th><th class="pb-3 px-2 text-center">Actions</th>
</tr></thead>
<tbody class="divide-y divide-white/5">
@forelse($transactions as $trx)
<tr class="hover:bg-white/5 transition">
<td class="py-4 px-2 text-sm text-gray-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}</td>
<td class="py-4 px-2 text-sm font-medium text-white">{{ $trx->title }}</td>
<td class="py-4 px-2 text-sm"><span class="px-2.5 py-1 rounded-full text-xs font-medium bg-white/5 text-gray-400 border border-white/10">{{ $trx->category ?? 'General' }}</span></td>
<td class="py-4 px-2 text-sm text-right whitespace-nowrap font-semibold {{ $trx->type == 'income' ? 'text-emerald-400' : 'text-rose-400' }}">{{ $trx->type == 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
<td class="py-4 px-2 text-sm flex items-center justify-center gap-2">
<button onclick="openEditModal({{ $trx->id }}, '{{ $trx->title }}', '{{ $trx->type }}', '{{ $trx->category }}', {{ $trx->amount }}, '{{ $trx->transaction_date }}')" class="p-1.5 text-indigo-400 hover:bg-indigo-500/10 rounded-lg transition" title="Edit"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
<form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')
<button type="submit" class="p-1.5 text-rose-400 hover:bg-rose-500/10 rounded-lg transition" title="Delete"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
</form>
</td>
</tr>
@empty
<tr><td colspan="5" class="py-8 text-center text-gray-500 text-sm">No transactions found.</td></tr>
@endforelse
</tbody></table>
</div></div>

</div>

<!-- Sidebar: Add Transaction -->
<div class="lg:col-span-1">
<div class="glass-card rounded-2xl p-6 sticky top-28">
<h2 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
Add Transaction
</h2>
<form action="{{ route('transactions.store') }}" method="POST">@csrf
<div class="space-y-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Title</label>
<input type="text" name="title" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white placeholder-gray-500" placeholder="E.g., Groceries"></div>
<div class="grid grid-cols-2 gap-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Type</label>
<select name="type" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"><option value="income" class="bg-gray-900">Pemasukan</option><option value="expense" selected class="bg-gray-900">Pengeluaran</option></select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Category</label>
<input type="text" name="category" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white placeholder-gray-500" placeholder="Food, Bill"></div>
</div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Amount (Rp)</label>
<div class="relative"><div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><span class="text-gray-500 text-sm font-medium">Rp</span></div>
<input type="number" name="amount" required class="glow-input w-full pl-10 pr-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white placeholder-gray-500" placeholder="0"></div></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Date</label>
<input type="date" name="transaction_date" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white" value="{{ date('Y-m-d') }}"></div>
<button type="submit" class="w-full mt-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold py-2.5 rounded-lg shadow-lg shadow-indigo-500/20 transition-all duration-300 text-sm">Simpan Transaksi</button>
</div></form>
</div></div>

</div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
<div class="glass-card w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
<div class="px-6 py-4 border-b border-white/10 flex justify-between items-center">
<h3 class="text-lg font-bold text-white">Edit Transaction</h3>
<button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition">✕</button>
</div>
<form id="editForm" method="POST" class="p-6">@csrf @method('PUT')
<div class="space-y-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Title</label>
<input type="text" name="title" id="edit_title" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
<div class="grid grid-cols-2 gap-4">
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Type</label>
<select name="type" id="edit_type" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"><option value="income" class="bg-gray-900">Income</option><option value="expense" class="bg-gray-900">Expense</option></select></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Category</label>
<input type="text" name="category" id="edit_category" class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
</div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Amount (Rp)</label>
<input type="number" name="amount" id="edit_amount" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
<div><label class="block text-sm font-semibold text-gray-300 mb-1">Date</label>
<input type="date" name="transaction_date" id="edit_date" required class="glow-input w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg focus:outline-none transition text-sm text-white"></div>
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-white/5 border border-white/10 text-gray-300 rounded-lg font-medium hover:bg-white/10 transition text-sm">Cancel</button>
<button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-500 transition text-sm">Update</button>
</div>
</form></div></div>

<script>
function openEditModal(id,title,type,category,amount,date){
document.getElementById('editForm').action='/transactions/'+id;
document.getElementById('edit_title').value=title;
document.getElementById('edit_type').value=type;
document.getElementById('edit_category').value=category;
document.getElementById('edit_amount').value=amount;
document.getElementById('edit_date').value=date;
document.getElementById('editModal').classList.remove('hidden');
}
function closeEditModal(){document.getElementById('editModal').classList.add('hidden')}
document.getElementById('editModal').addEventListener('click',function(e){if(e.target===this)closeEditModal()});

// AI Advisor
function analyzeFinance(){
const btn=document.getElementById('aiBtn');
const loading=document.getElementById('aiLoading');
const result=document.getElementById('aiResult');
btn.disabled=true;
document.getElementById('aiBtnText').textContent='Menganalisis...';
loading.classList.remove('hidden');
result.classList.add('hidden');
fetch('/ai-advisor',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}})
.then(r=>r.json()).then(data=>{
loading.classList.add('hidden');
result.classList.remove('hidden');
if(typeof marked!=='undefined'&&marked.parse){result.innerHTML=marked.parse(data.response||'No response');}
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

// Chart
document.addEventListener('DOMContentLoaded',function(){
const ctx=document.getElementById('financeChart').getContext('2d');
const labels={!! json_encode($chartLabels) !!};
const incomeData={!! json_encode($chartIncome) !!};
const expenseData={!! json_encode($chartExpense) !!};
const ig=ctx.createLinearGradient(0,0,0,400);
ig.addColorStop(0,'rgba(16,185,129,0.3)');ig.addColorStop(1,'rgba(16,185,129,0)');
const eg=ctx.createLinearGradient(0,0,0,400);
eg.addColorStop(0,'rgba(244,63,94,0.3)');eg.addColorStop(1,'rgba(244,63,94,0)');
new Chart(ctx,{type:'line',data:{labels:labels,datasets:[
{label:'Income',data:incomeData,borderColor:'#10b981',backgroundColor:ig,borderWidth:2,pointBackgroundColor:'#0a0a1a',pointBorderColor:'#10b981',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6,fill:true,tension:0.4},
{label:'Expense',data:expenseData,borderColor:'#f43f5e',backgroundColor:eg,borderWidth:2,pointBackgroundColor:'#0a0a1a',pointBorderColor:'#f43f5e',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6,fill:true,tension:0.4}
]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{usePointStyle:true,boxWidth:8,color:'#9ca3af',font:{family:"'Inter',sans-serif",size:12}}},tooltip:{backgroundColor:'rgba(15,15,35,0.95)',titleColor:'#fff',bodyColor:'#d1d5db',borderColor:'rgba(255,255,255,0.1)',borderWidth:1,padding:10,boxPadding:4,usePointStyle:true,callbacks:{label:function(c){let l=c.dataset.label||'';if(l)l+=': ';if(c.parsed.y!==null)l+=new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(c.parsed.y);return l}}}},scales:{x:{grid:{display:false},ticks:{color:'#6b7280',font:{family:"'Inter',sans-serif",size:11}}},y:{grid:{borderDash:[4,4],color:'rgba(255,255,255,0.05)'},ticks:{color:'#6b7280',font:{family:"'Inter',sans-serif",size:11},callback:function(v){if(v>=1000000)return(v/1000000)+'M';if(v>=1000)return(v/1000)+'K';return v}}}},interaction:{mode:'index',intersect:false}}});
});
</script>
</body>
</html>