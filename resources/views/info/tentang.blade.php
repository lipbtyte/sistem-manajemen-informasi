@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="bg-white p-2 rounded-lg border border-slate-100 hover:bg-slate-50 transition-all">
            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Tentang Aplikasi</h1>
            <p class="text-xs text-slate-500 mt-0.5">Informasi sistem SMI · SMAN 23 Bandung</p>
        </div>
    </div>

    {{-- Hero Card --}}
    <div class="bg-slate-900 rounded-xl overflow-hidden">
        <div class="px-8 py-8 flex flex-col md:flex-row items-center gap-6">
            <div class="w-20 h-20 bg-white rounded-2xl p-2 flex items-center justify-center shadow-xl flex-shrink-0">
                <img src="{{ asset('images/logo_sman23.png') }}" alt="Logo SMAN 23" class="h-full w-auto object-contain"
                     onerror="this.parentElement.innerHTML='<svg class=\'w-12 h-12 text-slate-800\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4\'/></svg>'">
            </div>
            <div class="text-center md:text-left">
                <div class="flex items-center gap-2 justify-center md:justify-start mb-1">
                    <span class="text-2xl font-black text-white tracking-tight">SMI</span>
                    <span class="px-2 py-0.5 bg-white/10 text-white/70 text-2xs font-bold rounded border border-white/20">v1.0.0</span>
                </div>
                <p class="text-sm font-semibold text-slate-300">Sistem Manajemen Informasi</p>
                <p class="text-xs text-slate-400 mt-1">SMA Negeri 23 Bandung</p>
            </div>
            <div class="md:ml-auto text-center md:text-right">
                <p class="text-2xs text-slate-500 uppercase tracking-widest font-bold">Rilis</p>
                <p class="text-sm font-bold text-white mt-0.5">Februari 2026</p>
            </div>
        </div>
        <div class="bg-white/5 px-8 py-4 border-t border-white/10 grid grid-cols-3 gap-4 text-center">
            <div>
                <p class="text-lg font-black text-white">3</p>
                <p class="text-2xs text-slate-400 font-semibold">Role Pengguna</p>
            </div>
            <div>
                <p class="text-lg font-black text-white">6</p>
                <p class="text-2xs text-slate-400 font-semibold">Modul Fitur</p>
            </div>
            <div>
                <p class="text-lg font-black text-white">100%</p>
                <p class="text-2xs text-slate-400 font-semibold">Internal Sekolah</p>
            </div>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Stack Teknologi --}}
        <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-2">
                <span class="text-base">⚙️</span>
                <h2 class="text-xs font-bold text-slate-800">Stack Teknologi</h2>
            </div>
            <div class="p-5 space-y-2">
                @php $tech = [
                    ['Laravel 12', 'Framework PHP', 'bg-rose-50 text-rose-600'],
                    ['PHP 8.2+', 'Backend Language', 'bg-indigo-50 text-indigo-600'],
                    ['MySQL', 'Relational Database', 'bg-blue-50 text-blue-600'],
                    ['Tailwind CSS', 'UI Framework', 'bg-sky-50 text-sky-600'],
                    ['Alpine.js 3', 'Reactive UI', 'bg-teal-50 text-teal-600'],
                    ['Laragon', 'Local Dev Server', 'bg-green-50 text-green-600'],
                ]; @endphp
                @foreach($tech as $t)
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800">{{ $t[0] }}</span>
                    <div class="flex items-center gap-2">
                        <span class="text-2xs text-slate-400">{{ $t[1] }}</span>
                        <span class="px-2 py-0.5 {{ $t[2] }} rounded text-2xs font-bold">✓</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Fitur Utama --}}
        <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-2">
                <span class="text-base">🚀</span>
                <h2 class="text-xs font-bold text-slate-800">Fitur Utama</h2>
            </div>
            <div class="p-5 space-y-2.5">
                @php $features = [
                    ['Absensi Guru & Siswa', 'Input kehadiran real-time dengan filter'],
                    ['Rekap Kinerja Guru', 'Penilaian performa berbasis data absensi'],
                    ['Laporan & Rekap', 'Export data kehadiran siswa'],
                    ['Manajemen User', 'RBAC dengan 3 level akses'],
                    ['Audit Log', 'Pencatatan seluruh aktivitas sistem'],
                    ['Mode Gelap', 'Toggle dark/light theme'],
                ]; @endphp
                @foreach($features as $f)
                <div class="flex items-start gap-2.5">
                    <div class="w-1.5 h-1.5 rounded-full bg-slate-900 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-xs font-bold text-slate-800">{{ $f[0] }}</p>
                        <p class="text-2xs text-slate-400">{{ $f[1] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Changelog --}}
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-2">
            <span class="text-base">📝</span>
            <h2 class="text-xs font-bold text-slate-800">Riwayat Pembaruan</h2>
        </div>
        <div class="p-5">
            <div class="space-y-4">
                @php $changelog = [
                    ['v1.0.0', 'Februari 2026', 'emerald', [
                        'Rilis perdana sistem SMI',
                        'Modul absensi guru & siswa',
                        'Rekap kinerja guru',
                        'Manajemen user dengan RBAC',
                        'Audit log seluruh aktivitas',
                        'Dark mode & profil dropdown',
                        'Fitur ubah & reset password',
                    ]],
                ]; @endphp
                @foreach($changelog as [$ver, $tgl, $color, $items])
                <div class="flex gap-4">
                    <div class="flex-shrink-0 text-right">
                        <span class="px-2 py-0.5 bg-{{ $color }}-50 text-{{ $color }}-700 text-2xs font-black rounded border border-{{ $color }}-100">{{ $ver }}</span>
                        <p class="text-2xs text-slate-400 mt-1 whitespace-nowrap">{{ $tgl }}</p>
                    </div>
                    <div class="flex-1 border-l-2 border-{{ $color }}-200 pl-4 pb-1">
                        <ul class="space-y-1">
                            @foreach($items as $item)
                            <li class="flex items-center gap-2 text-xs text-slate-600">
                                <svg class="w-3 h-3 text-{{ $color }}-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Kontak Teknis --}}
    <div class="bg-slate-900 rounded-xl p-5 flex flex-col md:flex-row items-center gap-4">
        <div class="flex-1 text-center md:text-left">
            <p class="text-xs font-bold text-white mb-1">Dukungan Teknis</p>
            <p class="text-2xs text-slate-400 leading-relaxed">Untuk pertanyaan teknis, bug report, atau permintaan fitur, hubungi Administrator Sistem SMAN 23 Bandung melalui jalur komunikasi resmi sekolah.</p>
        </div>
        <div class="bg-white/10 rounded-xl px-5 py-3 text-center border border-white/20 flex-shrink-0">
            <p class="text-2xs text-slate-400 font-bold uppercase tracking-wider">Administrator</p>
            <p class="text-sm font-bold text-white mt-1">SMAN 23 Bandung</p>
            <p class="text-2xs text-slate-400 mt-0.5">Sistem Internal Sekolah</p>
        </div>
    </div>

    <p class="text-center text-2xs text-slate-400 font-semibold pb-2">
        &copy; {{ date('Y') }} SMI — Sistem Manajemen Informasi · SMAN 23 Bandung · Hak cipta dilindungi
    </p>
</div>
@endsection
