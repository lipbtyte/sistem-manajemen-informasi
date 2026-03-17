<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SMI' }} | SMAN 23 Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        /* Konfigurasi Tailwind — dark mode via class, container enterprise dashboard */
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    fontSize: {
                        '2xs': ['0.625rem', { lineHeight: '0.875rem' }],
                    }
                }
            }
        }
        /* Terapkan dark mode sebelum render untuk mencegah flash */
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-scroll::-webkit-scrollbar { width: 3px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        /* Dark mode body transition */
        html.dark body { background-color: #0f172a; color: #e2e8f0; }
        html.dark .bg-white { background-color: #1e293b !important; }
        html.dark .bg-slate-50 { background-color: #0f172a !important; }
        html.dark .bg-slate-50\/80 { background-color: rgba(15,23,42,0.8) !important; }
        html.dark .border-slate-100 { border-color: #334155 !important; }
        html.dark .border-slate-200 { border-color: #334155 !important; }
        html.dark .border-slate-200\/80 { border-color: rgba(51,65,85,0.8) !important; }
        html.dark .text-slate-900 { color: #f1f5f9 !important; }
        html.dark .text-slate-800 { color: #e2e8f0 !important; }
        html.dark .text-slate-700 { color: #cbd5e1 !important; }
        html.dark .text-slate-600 { color: #94a3b8 !important; }
        html.dark .text-slate-500 { color: #64748b !important; }
        html.dark .text-slate-400 { color: #475569 !important; }
        html.dark .hover\:bg-slate-50:hover { background-color: #1e293b !important; }
        html.dark .hover\:bg-slate-100:hover { background-color: #334155 !important; }
        html.dark .bg-slate-100 { background-color: #334155 !important; }
        html.dark .divide-slate-50 > * + * { border-color: #1e293b !important; }
        html.dark .bg-slate-50\/50 { background-color: rgba(15,23,42,0.5) !important; }
        html.dark input, html.dark select, html.dark textarea {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }
        html.dark tr.hover\:bg-slate-50\/50:hover { background-color: rgba(30,41,59,0.5) !important; }
    </style>
</head>
<body class="h-full text-slate-900 text-sm selection:bg-indigo-100 selection:text-indigo-900">

    <div x-data="{ 
            sidebarOpen: false, 
            collapsed: localStorage.getItem('sidebarCollapsed') === 'true',
            profileOpen: false,
            darkMode: localStorage.getItem('darkMode') === 'true'
         }" 
         x-init="
            $watch('collapsed', v => localStorage.setItem('sidebarCollapsed', v));
            $watch('darkMode', v => {
                localStorage.setItem('darkMode', v);
                v ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark');
            });
         "
         class="min-h-full flex overflow-hidden">
        
        <!-- Overlay Mobile Sidebar -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

        <!-- ═══════════════════════════════════════════ -->
        <!-- SIDEBAR NAVIGASI                           -->
        <!-- ═══════════════════════════════════════════ -->
        <aside :class="{
                'translate-x-0': sidebarOpen,
                '-translate-x-full': !sidebarOpen,
                'lg:w-60': !collapsed,
                'lg:w-[4.5rem]': collapsed
               }" 
               class="fixed inset-y-0 left-0 z-50 bg-white border-r border-slate-200/80 transition-all duration-300 lg:static lg:inset-0 lg:translate-x-0 flex flex-col">
            
            <div class="flex flex-col h-full overflow-hidden">
                <!-- Logo / Brand -->
                <div class="h-14 flex items-center border-b border-slate-100 flex-shrink-0 relative transition-all duration-300"
                     :class="collapsed ? 'px-0 justify-center' : 'px-4'">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 overflow-hidden">
                        <div class="w-12 h-12 bg-white rounded-xl p-1.5 flex items-center justify-center shadow-lg flex-shrink-0">
                        <img src="{{ asset('images/logo_sman23.png') }}" alt="Logo SMAN 23" class="h-full w-auto object-contain"
                             onerror="this.parentElement.innerHTML='<svg class=\'w-8 h-8 text-slate-800\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4\'/></svg>'">
                    </div>
                        <div x-show="!collapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <span class="block font-extrabold text-slate-900 leading-none text-sm tracking-tight">SMI</span>
                            <span class="block text-2xs font-bold text-slate-400 uppercase tracking-widest mt-0.5 whitespace-nowrap">SMAN 23 Bandung</span>
                        </div>
                    </a>

                    <!-- Tombol Collapse Sidebar (Desktop) -->
                    <button @click="collapsed = !collapsed" 
                            class="hidden lg:flex absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white border border-slate-200 rounded-full items-center justify-center text-slate-400 hover:text-slate-900 hover:border-slate-400 shadow-sm transition-all z-50">
                        <svg class="w-3 h-3 transition-transform duration-300" :class="collapsed ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Menu Navigasi -->
                <nav class="flex-1 overflow-y-auto sidebar-scroll py-3 px-2.5 space-y-0.5">
                    @php
                        $userRole = auth()->user()->role;
                        $menus = [
                            ['label' => 'Dashboard Utama', 'route' => 'dashboard', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>'],
                            ['label' => 'Absensi Guru', 'route' => 'kehadiran.index', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>'],
                        ];

                        // Absensi Siswa — semua kecuali guru_penilai
                        if ($userRole !== 'guru_penilai') {
                            $menus[] = ['label' => 'Absensi Siswa', 'route' => 'siswa.absensi.index', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>'];
                        }

                        // Menu penilaian — admin, manajemen, guru_penilai
                        if (in_array($userRole, ['admin', 'manajemen_guru', 'guru_penilai'])) {
                            if (in_array($userRole, ['admin', 'manajemen_guru'])) {
                                $menus[] = ['label' => 'Rekap Kehadiran Guru', 'route' => 'rekap-kehadiran.index', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'];
                            }
                            $menus[] = ['label' => 'Penilaian Kinerja', 'route' => 'penilaian-kinerja.index', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>'];
                            $menus[] = ['label' => 'Penilaian MGMP', 'route' => 'penilaian-mgmp.index', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'];
                        }

                        // Penilaian MGMP juga untuk sekretaris
                        if ($userRole === 'sekretaris_kelas') {
                            $menus[] = ['label' => 'Penilaian MGMP', 'route' => 'penilaian-mgmp.index', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'];
                        }

                        // Laporan — admin & manajemen only
                        if (in_array($userRole, ['admin', 'manajemen_guru'])) {
                            $menus[] = ['label' => 'Laporan Rekap Siswa', 'route' => 'laporan.index', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 6v-3m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16v13a2 2 0 01-2 2H6a2 2 0 01-2-2V7z"/></svg>'];
                        }

                        if ($userRole === 'admin') {
                            $menus[] = ['label' => 'Audit & Log Sistem', 'route' => 'admin.audit_logs', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'];
                            $menus[] = ['label' => 'Pengaturan Sistem', 'route' => 'admin.settings', 'icon' => '<svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'];
                        }
                    @endphp

                    @foreach($menus as $menu)
                        <a href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}" 
                           class="flex items-center gap-2.5 rounded-lg text-[13px] font-semibold transition-all group relative
                                  {{ request()->routeIs($menu['route'] . '*') ? 'bg-slate-900 text-white shadow-md shadow-slate-200/50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                           :class="collapsed ? 'px-0 justify-center h-10 w-10 mx-auto' : 'px-3.5 py-2.5'">
                            <span class="{{ request()->routeIs($menu['route'] . '*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-700' }} flex-shrink-0 transition-colors">
                                {!! $menu['icon'] !!}
                            </span>
                            <span x-show="!collapsed" x-transition class="truncate">{{ $menu['label'] }}</span>

                            <!-- Tooltip saat collapsed -->
                            <div x-show="collapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-2xs font-bold uppercase tracking-wider rounded-md opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity whitespace-nowrap z-[60]">
                                {{ $menu['label'] }}
                                <div class="absolute right-full top-1/2 -translate-y-1/2 border-[5px] border-transparent border-r-slate-900"></div>
                            </div>
                        </a>
                    @endforeach
                </nav>

                <!-- Tombol Logout (bawah sidebar) -->
                <div class="p-3 border-t border-slate-100 flex-shrink-0" :class="collapsed ? 'px-2' : 'px-3'">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-slate-50 text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition-all font-semibold text-xs overflow-hidden"
                                :class="collapsed ? 'px-0 h-10 w-10 mx-auto bg-transparent' : ''">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span x-show="!collapsed" class="truncate">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- ═══════════════════════════════════════════ -->
        <!-- AREA KONTEN UTAMA                          -->
        <!-- ═══════════════════════════════════════════ -->
        <div class="flex-1 flex flex-col min-w-0 bg-slate-50/80">
            <!-- Topbar / Header -->
            <header class="h-14 bg-white border-b border-slate-200/80 sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6">
                <!-- Hamburger Mobile -->
                <button @click="sidebarOpen = true" class="lg:hidden p-1.5 text-slate-500 hover:bg-slate-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                
                <!-- Breadcrumb / Judul Halaman -->
                <div class="hidden lg:flex items-center gap-2 text-xs text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="font-semibold">SMI</span>
                    <span>/</span>
                    <span class="font-bold text-slate-600">{{ $title ?? 'Dashboard' }}</span>
                </div>

                <!-- ═══ PROFIL USER DROPDOWN ═══ -->
                <div class="flex items-center gap-3 ml-auto relative">
                    <button @click="profileOpen = !profileOpen"
                            class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg hover:bg-slate-50 transition-all cursor-pointer group">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-800 leading-none group-hover:text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider mt-0.5">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center text-[10px] font-bold text-white shadow-sm flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <svg class="w-3 h-3 text-slate-400 flex-shrink-0 transition-transform" :class="profileOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <!-- ════ Popup Dropdown Profil Lengkap ════ -->
                    <div x-show="profileOpen"
                         @click.away="profileOpen = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="absolute right-0 top-full mt-1.5 w-72 bg-white rounded-xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden z-50"
                         style="display:none">
                        
                        <!-- ── Info User Header ── -->
                        <div class="p-4 bg-gradient-to-br from-slate-900 to-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-white leading-none truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-2xs text-slate-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                    @php
                                        $roleBadge = match(auth()->user()->role) {
                                            'admin'            => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                                            'manajemen_guru'   => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                            'sekretaris_kelas' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                            'guru_penilai'     => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30',
                                            default            => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                                        };
                                    @endphp
                                    <span class="inline-flex px-2 py-0.5 mt-1.5 rounded text-2xs font-bold uppercase tracking-wider border {{ $roleBadge }}">
                                        Role: {{ strtoupper(str_replace('_', ' ', auth()->user()->role)) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- ── Menu Akun ── -->
                        <div class="py-1">
                            <p class="px-4 pt-2 pb-1 text-2xs font-bold text-slate-400 uppercase tracking-wider">Keamanan Akun</p>
                            <a href="{{ route('profile.password.form') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                                <div class="w-6 h-6 rounded-md bg-slate-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </div>
                                Ubah Password
                            </a>
                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('settings.users') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                                <div class="w-6 h-6 rounded-md bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                Reset Password User <span class="ml-auto text-2xs bg-indigo-50 text-indigo-500 px-1.5 py-0.5 rounded font-bold">Admin</span>
                            </a>
                            @endif
                        </div>

                        <div class="border-t border-slate-100 py-1">
                            <p class="px-4 pt-2 pb-1 text-2xs font-bold text-slate-400 uppercase tracking-wider">Preferensi</p>
                            <!-- Dark Mode Toggle -->
                            <div class="flex items-center justify-between px-4 py-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-6 h-6 rounded-md bg-slate-100 flex items-center justify-center flex-shrink-0">
                                        <svg x-show="!darkMode" class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                                        <svg x-show="darkMode" class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-semibold text-slate-600" x-text="darkMode ? 'Mode Terang' : 'Mode Gelap'"></span>
                                        <p class="text-2xs text-slate-400" x-text="darkMode ? 'Klik untuk ke mode terang' : 'Klik untuk ke mode gelap'"></p>
                                    </div>
                                </div>
                                <button @click="darkMode = !darkMode" 
                                        class="relative w-9 h-5 rounded-full transition-colors flex-shrink-0"
                                        :class="darkMode ? 'bg-indigo-600' : 'bg-slate-200'">
                                    <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-transform"
                                          :class="darkMode ? 'translate-x-4' : 'translate-x-0'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 py-1">
                            <p class="px-4 pt-2 pb-1 text-2xs font-bold text-slate-400 uppercase tracking-wider">Informasi</p>
                            <a href="{{ route('bantuan') }}" @click="profileOpen = false" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                                <div class="w-6 h-6 rounded-md bg-blue-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                Bantuan Sistem
                            </a>
                            <a href="{{ route('tentang') }}" @click="profileOpen = false" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                                <div class="w-6 h-6 rounded-md bg-slate-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                Tentang Aplikasi
                                <span class="ml-auto text-2xs text-slate-400 font-semibold">SMI v2.3.0</span>
                            </a>
                        </div>

                        <!-- ── Logout ── -->
                        <div class="border-t border-slate-100 p-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                    <div class="w-6 h-6 rounded-md bg-rose-50 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-3.5 h-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    </div>
                                    Keluar dari Sistem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Konten Halaman -->
            <main class="flex-1 p-4 sm:p-6">
                <div class="max-w-[1360px] mx-auto">
                    {{-- Toast Sukses --}}
                    @if(session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                         class="fixed top-4 right-4 z-[110] max-w-xs w-full bg-slate-900 text-white p-3.5 rounded-lg shadow-xl flex items-center gap-3 border border-white/10">
                        <div class="bg-emerald-500 p-1 rounded">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </div>
                        <p class="text-xs font-semibold">{{ session('success') }}</p>
                    </div>
                    @endif

                    {{-- Toast Error --}}
                    @if(session('error'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
                         class="fixed top-4 right-4 z-[110] max-w-xs w-full bg-rose-600 text-white p-3.5 rounded-lg shadow-xl flex items-center gap-3">
                        <div class="bg-white/20 p-1 rounded">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                        </div>
                        <p class="text-xs font-semibold">{{ session('error') }}</p>
                    </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <!-- Footer Compact -->
            <footer class="px-6 py-3 border-t border-slate-200/60 flex flex-col sm:flex-row justify-between items-center gap-2 text-2xs font-semibold text-slate-400 uppercase tracking-wider">
                <span>&copy; {{ date('Y') }} SMI — SMAN 23 Bandung</span>
                <span>v2.3.0 · Sistem Manajemen Informasi</span>
            </footer>
        </div>
    </div>
</body>
</html>
