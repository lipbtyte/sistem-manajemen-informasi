<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Kesalahan Server | SMI SMAN 23 Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes pulse-slow { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .pulse-slow { animation: pulse-slow 2s ease-in-out infinite; }
    </style>
</head>
<body class="h-full bg-slate-50 flex items-center justify-center p-4">
    <div class="text-center max-w-md w-full">
        {{-- Ilustrasi --}}
        <div class="mb-8 inline-block">
            <div class="relative mx-auto w-36 h-36">
                <div class="w-36 h-36 bg-rose-600 rounded-3xl flex items-center justify-center shadow-2xl shadow-rose-600/25">
                    <svg class="w-16 h-16 text-white pulse-slow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="absolute -top-2 -right-2 w-8 h-8 bg-amber-400 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-slate-900 text-xs font-black">!</span>
                </div>
            </div>
        </div>

        {{-- Kode Error --}}
        <div class="mb-2">
            <span class="text-8xl font-black text-slate-900 leading-none tracking-tighter">500</span>
        </div>

        <h1 class="text-xl font-bold text-slate-900 mb-2">Terjadi Kesalahan Server</h1>
        <p class="text-sm text-slate-500 font-medium leading-relaxed mb-8">
            Server mengalami masalah saat memproses permintaan Anda.<br>
            Tim Administrator telah diberitahu. Silakan coba lagi dalam beberapa saat.
        </p>

        {{-- Info box --}}
        <div class="bg-rose-50 border border-rose-100 rounded-xl p-3 mb-6 text-left flex items-start gap-2.5">
            <svg class="w-4 h-4 text-rose-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <p class="text-xs font-bold text-rose-700 mb-0.5">Jika masalah berlanjut:</p>
                <p class="text-xs text-rose-600">Hubungi Administrator Sistem melalui jalur resmi sekolah untuk mendapatkan bantuan.</p>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <button onclick="window.location.reload()" 
                    class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Coba Lagi
            </button>
            @auth
            <a href="{{ route('dashboard') }}" 
               class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-black transition-all shadow-md shadow-slate-900/20">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Ke Dashboard
            </a>
            @else
            <a href="{{ route('login') }}" 
               class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-black transition-all shadow-md shadow-slate-900/20">
                Login
            </a>
            @endauth
        </div>

        <p class="text-2xs text-slate-300 font-bold uppercase tracking-widest mt-10">
            SMI · SMAN 23 Bandung
        </p>
    </div>
</body>
</html>
