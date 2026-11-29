<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar akun gratis di Bromanto Keuangan untuk mulai mencatat dan menganalisis keuangan pribadimu.">
    <title>Daftar Akun - Bromanto Keuangan</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>if(localStorage.getItem('theme')==='light')document.documentElement.classList.add('light');</script>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=optional" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=optional" rel="stylesheet"></noscript>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #0b0f19;
            background-image: radial-gradient(700px circle at 50% 0%, rgba(16, 185, 129, 0.07), transparent 65%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 text-slate-100 antialiased">
    <button type="button" onclick="toggleTheme()" class="fixed top-4 right-4 p-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 transition-colors" title="Ganti tema Terang / Gelap" aria-label="Ganti tema">
        <svg class="theme-sun h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <svg class="theme-moon h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
    </button>
    <div class="auth-card w-full max-w-md bg-[#111827] border border-slate-800 rounded-2xl shadow-xl p-8 sm:p-9">
        <div class="text-center mb-7">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Buat Akun Baru</h1>
            <p class="text-slate-400 mt-1.5 text-sm">Mulai catat & kelola keuanganmu secara gratis</p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-300 px-4 py-3 rounded-xl mb-5 text-sm">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Mendaftarkan...';">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-slate-300 mb-1.5 text-sm font-medium">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus
                    class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-colors"
                    placeholder="Nama kamu">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-slate-300 mb-1.5 text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                    class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-colors"
                    placeholder="nama@email.com">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-slate-300 mb-1.5 text-sm font-medium">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required
                    class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-colors"
                    placeholder="Minimal 8 karakter">
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-slate-300 mb-1.5 text-sm font-medium">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required
                    class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-colors"
                    placeholder="Ulangi password">
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 disabled:opacity-60 text-white py-2.5 rounded-xl font-semibold text-sm transition-colors">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-800 text-center">
            <p class="text-sm text-slate-400">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-emerald-400 hover:text-emerald-300 font-medium transition-colors">Masuk</a>
            </p>
        </div>
    </div>
    <script>function toggleTheme(){const isLight=document.documentElement.classList.toggle('light');localStorage.setItem('theme',isLight?'light':'dark');}</script>
</body>
</html>
