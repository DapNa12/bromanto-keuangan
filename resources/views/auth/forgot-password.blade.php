<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Bromanto Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.08); }
        .glow-input:focus { box-shadow: 0 0 20px rgba(99,102,241,0.3); }
        @keyframes float1 { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(25px,-20px) scale(1.08)} }
        @keyframes float2 { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(-20px,15px) scale(1.05)} }
        .orb1 { animation: float1 9s ease-in-out infinite; }
        .orb2 { animation: float2 11s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#0a0a1a] min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="orb1 absolute top-[20%] right-[10%] w-80 h-80 bg-amber-500/15 rounded-full blur-3xl"></div>
        <div class="orb2 absolute bottom-[15%] left-[15%] w-96 h-96 bg-indigo-600/15 rounded-full blur-3xl"></div>
    </div>
    <div class="glass w-full max-w-md rounded-3xl shadow-2xl p-10 z-10 relative">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-amber-500 to-indigo-500 mb-4 shadow-lg shadow-amber-500/20 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Lupa Password?</h1>
            <p class="text-gray-400 mt-2 text-sm font-medium leading-relaxed">Masukkan email akun kamu dan kami akan mengirimkan link reset password.</p>
        </div>
        @if (session('status'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl mb-6"><p class="font-medium text-sm">{{ session('status') }}</p></div>
        @endif
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl mb-6"><p class="font-medium text-sm">{{ $errors->first() }}</p></div>
        @endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-300 mb-2 text-sm font-semibold">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                    </div>
                    <input type="email" name="email" required autofocus class="glow-input w-full pl-11 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:outline-none focus:border-indigo-500 transition-all text-white placeholder-gray-500" placeholder="nama@email.com">
                </div>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-indigo-600 hover:from-amber-400 hover:to-indigo-500 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 transform hover:-translate-y-0.5 transition-all duration-300">Kirim Link Reset Password</button>
            <p class="text-center text-gray-500 mt-8 text-sm font-medium">Sudah ingat password? <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 transition">Login di sini</a></p>
        </form>
    </div>
</body>
</html>