<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bromanto Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.08); }
        .glow-input:focus { box-shadow: 0 0 20px rgba(99,102,241,0.3); }
        @keyframes float1 { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(-30px,20px) scale(1.1)} }
        @keyframes float2 { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(20px,-25px) scale(1.05)} }
        .orb1 { animation: float1 9s ease-in-out infinite; }
        .orb2 { animation: float2 11s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#0a0a1a] min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="orb1 absolute bottom-[10%] left-[10%] w-80 h-80 bg-pink-600/20 rounded-full blur-3xl"></div>
        <div class="orb2 absolute top-[10%] right-[10%] w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl"></div>
    </div>
    <div class="glass w-full max-w-md rounded-3xl shadow-2xl p-10 z-10 relative">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-pink-500 to-indigo-500 mb-4 shadow-lg shadow-pink-500/25 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Create Account</h1>
            <p class="text-gray-400 mt-2 text-sm font-medium">Mulai kelola keuanganmu hari ini</p>
        </div>
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl mb-6"><p class="font-medium text-sm">{{ $errors->first() }}</p></div>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-300 mb-2 text-sm font-semibold">Full Name</label>
                <input type="text" name="name" required autofocus class="glow-input w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:outline-none focus:border-indigo-500 transition-all text-white placeholder-gray-500" placeholder="John Doe">
            </div>
            <div class="mb-5">
                <label class="block text-gray-300 mb-2 text-sm font-semibold">Email Address</label>
                <input type="email" name="email" required class="glow-input w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:outline-none focus:border-indigo-500 transition-all text-white placeholder-gray-500" placeholder="you@example.com">
            </div>
            <div class="mb-5">
                <label class="block text-gray-300 mb-2 text-sm font-semibold">Password</label>
                <input type="password" name="password" required class="glow-input w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:outline-none focus:border-indigo-500 transition-all text-white placeholder-gray-500" placeholder="••••••••">
            </div>
            <div class="mb-8">
                <label class="block text-gray-300 mb-2 text-sm font-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="glow-input w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:outline-none focus:border-indigo-500 transition-all text-white placeholder-gray-500" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-pink-600 to-indigo-600 hover:from-pink-500 hover:to-indigo-500 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-pink-500/25 hover:shadow-pink-500/40 transform hover:-translate-y-0.5 transition-all duration-300">Sign Up</button>
            <p class="text-center text-gray-500 mt-8 text-sm font-medium">Already have an account? <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 transition">Log in here</a></p>
        </form>
    </div>
</body>
</html>