<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SMI — SMAN 23 Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    fontSize: { '2xs': ['0.625rem', { lineHeight: '0.875rem' }] }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { backdrop-filter: blur(16px); }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-6px); } }
        .float-anim { animation: float 4s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-full bg-slate-900 flex items-center justify-center p-4 text-slate-900">

    {{-- Background Pattern --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-slate-700/40 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-slate-800/30 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative w-full max-w-sm" x-data="{ showPw: false }">
        {{-- Card --}}
        <div class="bg-white/[0.06] glass border border-white/10 rounded-2xl overflow-hidden shadow-2xl">
            {{-- Header --}}
            <div class="px-8 pt-8 pb-6 border-b border-white/10">
                <div class="flex items-center gap-4 float-anim">
                    <div class="w-12 h-12 bg-white rounded-xl p-1.5 flex items-center justify-center shadow-lg flex-shrink-0">
                        <img src="{{ asset('images/logo_sman23.png') }}" alt="Logo SMAN 23" class="h-full w-auto object-contain"
                             onerror="this.parentElement.innerHTML='<svg class=\'w-8 h-8 text-slate-800\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4\'/></svg>'">
                    </div>
                    <div>
                        <h1 class="text-lg font-extrabold text-white leading-tight tracking-tight">SMI</h1>
                        <p class="text-2xs font-bold text-slate-400 uppercase tracking-widest mt-0.5">SMAN 23 Bandung</p>
                    </div>
                </div>
                <p class="mt-4 text-sm font-bold text-white leading-snug">Selamat Datang</p>
                <p class="text-2xs text-slate-400 mt-0.5">Masuk ke Sistem Manajemen Informasi Sekolah</p>
            </div>

            {{-- Form --}}
            <form action="{{ route('login.post') }}" method="POST" class="px-8 py-6 space-y-4">
                @csrf

                {{-- Error Alert --}}
                @if($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/30 rounded-xl p-3 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-rose-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        @foreach($errors->all() as $error)
                        <p class="text-xs text-rose-300 font-medium">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Email --}}
                <div class="space-y-1.5">
                    <label class="block text-2xs font-bold text-slate-400 uppercase tracking-wider">Email</label>
                    <input type="email" name="email" id="email" required autocomplete="email"
                           value="{{ old('email') }}"
                           class="w-full bg-white/10 border border-white/15 text-white placeholder-slate-500 rounded-xl px-4 py-3 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500/60 focus:border-transparent transition-all"
                           placeholder="admin@sman23bandung.sch.id">
                </div>

                {{-- Password --}}
                <div class="space-y-1.5">
                    <label class="block text-2xs font-bold text-slate-400 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <input :type="showPw ? 'text' : 'password'" name="password" id="password" required autocomplete="current-password"
                               class="w-full bg-white/10 border border-white/15 text-white placeholder-slate-500 rounded-xl px-4 py-3 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500/60 focus:border-transparent transition-all pr-11"
                               placeholder="••••••••">
                        <button type="button" @click="showPw = !showPw"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors p-0.5">
                            <svg x-show="!showPw" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPw" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" 
                           class="w-3.5 h-3.5 rounded border-slate-600 bg-white/10 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0">
                    <label for="remember" class="text-xs font-semibold text-slate-400 cursor-pointer">Ingat saya selama 30 hari</label>
                </div>

                {{-- Submit --}}
                <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl text-sm tracking-wide transition-all active:scale-[0.98] shadow-lg shadow-indigo-500/20 flex items-center justify-center gap-2 mt-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Masuk ke Dashboard
                </button>

                {{-- Lupa Password --}}
                <div class="pt-1 border-t border-white/10">
                    <div class="bg-amber-500/10 border border-amber-500/20 rounded-xl p-3 flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="text-xs font-semibold text-amber-300">Lupa Password?</p>
                            <p class="text-2xs text-amber-400/80 mt-0.5">Hubungi Admin Sistem untuk mereset password Anda. Sistem ini tidak menggunakan email reset otomatis.</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Footer --}}
        <p class="text-center text-2xs text-slate-600 mt-6 font-semibold tracking-wider uppercase">
            &copy; {{ date('Y') }} SMI — SMAN 23 Bandung
        </p>
    </div>
</body>
</html>
