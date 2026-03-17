<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | SMI SMAN 23 Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-8px); } }
        .float { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="h-full bg-slate-50 flex items-center justify-center p-4">
    <div class="text-center max-w-md w-full">
        {{-- Ilustrasi --}}
        <div class="float mb-8 inline-block">
            <div class="relative mx-auto w-36 h-36">
                <div class="w-36 h-36 bg-slate-900 rounded-3xl flex items-center justify-center shadow-2xl shadow-slate-900/20">
                    <svg class="w-16 h-16 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="absolute -top-2 -right-2 w-8 h-8 bg-amber-400 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-slate-900 text-xs font-black">?</span>
                </div>
            </div>
        </div>

        {{-- Kode Error --}}
        <div class="mb-2">
            <span class="text-8xl font-black text-slate-900 leading-none tracking-tighter">404</span>
        </div>

        <h1 class="text-xl font-bold text-slate-900 mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-sm text-slate-500 font-medium leading-relaxed mb-8">
            Halaman yang Anda cari mungkin telah dihapus, dipindahkan, atau tidak pernah ada.<br>
            Periksa kembali URL yang Anda masukkan.
        </p>

        {{-- Tombol Aksi --}}
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ url()->previous() }}" 
               class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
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
