@extends('layouts.app')

@section('content')
<div class="space-y-5">
    {{-- ═══ Header Selamat Datang (Compact) ═══ --}}
    <div class="bg-white rounded-xl p-5 border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4 text-center md:text-left">
            <div class="w-14 h-14 rounded-xl bg-slate-900 flex items-center justify-center text-white shadow-md flex-shrink-0">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900 tracking-tight">Selamat Datang, {{ auth()->user()->name }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">Sistem Manajemen Informasi SMAN 23 Bandung — <span class="font-bold text-slate-700 uppercase text-2xs">{{ str_replace('_', ' ', auth()->user()->role) }}</span></p>
                <p class="text-2xs text-slate-400 font-semibold mt-1.5 flex items-center gap-1.5 justify-center md:justify-start uppercase tracking-wider">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 px-3 py-1.5 bg-emerald-50 rounded-lg border border-emerald-100">
            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
            <span class="text-2xs font-semibold text-emerald-600 uppercase tracking-wider">Terhubung</span>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    {{-- ═══ DASHBOARD ADMIN ═══ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Database Guru</p>
            <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $totalGuru }}</h3>
            <p class="text-2xs text-slate-400 mt-2 pt-2 border-t border-slate-50">Pendidik Aktif</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Database Siswa</p>
            <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalSiswa) }}</h3>
            <p class="text-2xs text-slate-400 mt-2 pt-2 border-t border-slate-50">Peserta Didik</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Laporan Hari Ini</p>
            <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $rekapKbm }}</h3>
            <p class="text-2xs text-slate-400 mt-2 pt-2 border-t border-slate-50">Jurnal Terinput</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Rombel Kelas</p>
            <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $totalKelas }}</h3>
            <p class="text-2xs text-slate-400 mt-2 pt-2 border-t border-slate-50">Unit Ruangan</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Log Aktivitas --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-100 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-50 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Log Aktivitas Terbaru</h2>
                <a href="{{ route('admin.audit_logs') }}" class="text-2xs font-semibold text-slate-400 hover:text-slate-600">Selengkapnya →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-50">
                            <th class="px-4 py-2 text-2xs font-semibold text-slate-400 uppercase tracking-wider">Waktu</th>
                            <th class="px-4 py-2 text-2xs font-semibold text-slate-400 uppercase tracking-wider">User</th>
                            <th class="px-4 py-2 text-2xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @php $logs = \App\Models\AuditLog::with('user')->latest()->take(8)->get(); @endphp
                        @foreach($logs as $log)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-2 text-xs text-slate-400">{{ $log->created_at->diffForHumans() }}</td>
                            <td class="px-4 py-2 text-xs font-semibold text-slate-700">{{ $log->user->name ?? 'SYSTEM' }}</td>
                            <td class="px-4 py-2"><span class="px-1.5 py-0.5 rounded text-2xs font-semibold bg-slate-50 text-slate-500 border border-slate-100">{{ $log->aktivitas }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Panel Admin --}}
        <div class="space-y-3">
            <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider px-1">Kendali Cepat</h2>
            <a href="{{ route('admin.settings') }}" class="block p-4 bg-slate-900 rounded-xl text-white hover:bg-black transition-all active:scale-[0.98]">
                <p class="text-sm font-bold tracking-tight">Konfigurasi Pengguna</p>
                <p class="text-2xs text-slate-400 mt-1 uppercase tracking-wider">Hak Akses & Akun</p>
            </a>
            <a href="{{ route('settings.jadwal') }}" class="block p-4 bg-white border border-slate-100 rounded-xl hover:bg-slate-50 transition-all active:scale-[0.98]">
                <p class="text-sm font-bold tracking-tight text-slate-900">Pengaturan Akademik</p>
                <p class="text-2xs text-slate-400 mt-1 uppercase tracking-wider">Jadwal & KBM</p>
            </a>
        </div>
    </div>

    @elseif(auth()->user()->role === 'manajemen_guru')
    {{-- ═══ DASHBOARD MANAJEMEN GURU ═══ --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-xl p-6 border border-slate-100 flex flex-col justify-center items-center text-center">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Kehadiran Guru (Bulanan)</p>
            <div class="relative w-32 h-32 flex items-center justify-center">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="64" cy="64" r="55" stroke="currentColor" stroke-width="10" fill="transparent" class="text-slate-100"></circle>
                    <circle cx="64" cy="64" r="55" stroke="currentColor" stroke-width="10" fill="transparent" stroke-dasharray="345" stroke-dashoffset="{{ 345 - (345 * ($persentaseHadir ?? 85) / 100) }}" class="text-slate-900 transition-all duration-1000"></circle>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-3xl font-bold text-slate-900">{{ $persentaseHadir ?? 85 }}%</span>
                    <span class="text-2xs font-semibold text-slate-400 uppercase tracking-wider mt-0.5">Efektivitas</span>
                </div>
            </div>
        </div>
        <div class="md:col-span-2 bg-slate-900 rounded-xl p-6 text-white relative overflow-hidden">
            <h3 class="text-base font-bold tracking-tight mb-2">Monitoring Real-Time KBM</h3>
            <p class="text-slate-400 text-xs mb-6">Terpantau <span class="font-bold text-white">{{ $rekapKbm }}</span> laporan jurnal mengajar hari ini.</p>
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white/5 rounded-lg p-3 border border-white/5">
                    <p class="text-2xs text-slate-500 uppercase tracking-wider mb-1">Estimasi Selesai</p>
                    <p class="text-lg font-bold">15:30 WIB</p>
                </div>
                <div class="bg-white/5 rounded-lg p-3 border border-white/5">
                    <p class="text-2xs text-slate-500 uppercase tracking-wider mb-1">Total Guru</p>
                    <p class="text-lg font-bold">{{ $totalGuru }} Staff</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-50 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Kehadiran Terbaru</h2>
                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 text-2xs font-semibold rounded border border-emerald-100">Terverifikasi</span>
            </div>
            <div class="divide-y divide-slate-50 max-h-[360px] overflow-y-auto sidebar-scroll">
                @php $recentReports = \App\Models\Kehadiran::with('guru')->latest()->take(6)->get(); @endphp
                @foreach($recentReports as $rep)
                <div class="flex items-center justify-between px-4 py-3 hover:bg-slate-50/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center font-bold text-slate-700 text-2xs uppercase">{{ substr($rep->guru->nama_guru, 0, 2) }}</div>
                        <div>
                            <p class="text-xs font-semibold text-slate-800">{{ $rep->guru->nama_guru }}</p>
                            <p class="text-2xs text-slate-400 mt-0.5">Jam Ke-{{ $rep->jam_ke }}</p>
                        </div>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-2xs font-semibold {{ $rep->status_kehadiran == 'Hadir' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">{{ $rep->status_kehadiran }}</span>
                </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 p-6 flex flex-col justify-center items-center text-center">
            <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-slate-700 border border-slate-100 mb-4">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 6v-3m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16v13a2 2 0 01-2 2H6a2 2 0 01-2-2V7z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Pelaporan Kinerja Akademik</h3>
            <p class="text-xs text-slate-400 mt-2 max-w-xs">Generate rekapitulasi performa pengajaran guru secara kolektif.</p>
            <a href="{{ route('performance.index') }}" class="mt-4 w-full bg-slate-900 text-white font-semibold py-2.5 rounded-lg hover:bg-black transition-all text-xs">Unduh Rekapitulasi PKG</a>
        </div>
    </div>

    @elseif(auth()->user()->role === 'sekretaris_kelas')
    {{-- ═══ DASHBOARD SEKRETARIS KELAS ═══ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl p-5 border border-slate-100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 tracking-tight">Monitoring Kelas {{ $kelas->nama_kelas ?? '—' }}</h2>
                        <p class="text-2xs text-slate-400 uppercase tracking-wider mt-0.5">Rekapitulasi Jurnal Mengajar Harian</p>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="text-center p-3 bg-slate-50 rounded-lg border border-slate-100">
                        <p class="text-xl font-bold text-slate-900 mb-1">{{ $statsKelas['Hadir'] ?? 0 }}</p>
                        <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Hadir</p>
                    </div>
                    <div class="text-center p-3 bg-slate-50 rounded-lg border border-slate-100">
                        <p class="text-xl font-bold text-slate-900 mb-1">{{ $statsKelas['Mendampingi'] ?? 0 }}</p>
                        <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Pendamping</p>
                    </div>
                    <div class="text-center p-3 bg-slate-50 rounded-lg border border-slate-100">
                        <p class="text-xl font-bold text-slate-900 mb-1">{{ $statsKelas['Tidak Hadir'] ?? 0 }}</p>
                        <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Absen</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-50 flex items-center justify-between">
                    <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Riwayat Jurnal Hari Ini</h2>
                    <span class="text-2xs text-slate-400 font-semibold">{{ now()->format('H:i') }}</span>
                </div>
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-50">
                        @forelse($historyHarian ?? [] as $hist)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-2.5 w-16">
                                <div class="px-2 py-1 bg-slate-50 rounded border border-slate-100 text-center">
                                    <span class="text-2xs text-slate-400 block">JAM</span>
                                    <span class="text-xs font-bold text-slate-700">{{ $hist->jam_ke }}</span>
                                </div>
                            </td>
                            <td class="px-3 py-2.5">
                                <p class="text-xs font-semibold text-slate-800">{{ $hist->guru->nama_guru }}</p>
                                <p class="text-2xs text-slate-400 mt-0.5">{{ $hist->guru->mata_pelajaran }}</p>
                            </td>
                            <td class="px-4 py-2.5 text-right">
                                <span class="px-1.5 py-0.5 rounded text-2xs font-semibold {{ $hist->status_kehadiran == 'Hadir' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">{{ $hist->status_kehadiran }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada data jurnal hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Panel Cepat Sekretaris --}}
        <div class="space-y-3">
            <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider px-1">Panel Kelas</h2>
            <a href="{{ route('kehadiran.create') }}" class="block bg-slate-900 rounded-xl p-4 text-white hover:bg-black transition-all active:scale-[0.98]">
                <div class="w-9 h-9 bg-white/10 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                </div>
                <h3 class="text-sm font-bold">Input Jurnal Guru</h3>
                <p class="text-2xs text-slate-400 mt-1 uppercase tracking-wider">Catat Kehadiran Pendidik</p>
            </a>
            <a href="{{ route('siswa.absensi.index') }}" class="block bg-white border border-slate-100 rounded-xl p-4 hover:bg-slate-50 transition-all active:scale-[0.98]">
                <div class="w-9 h-9 bg-slate-50 rounded-lg flex items-center justify-center mb-4 border border-slate-100">
                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Presensi Siswa</h3>
                <p class="text-2xs text-slate-400 mt-1 uppercase tracking-wider">Input Kehadiran Siswa</p>
            </a>
            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3">
                <div class="flex items-start gap-3">
                    <div class="bg-slate-800 p-1.5 rounded text-white flex-shrink-0">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xs font-bold text-slate-700">Petunjuk Teknis</p>
                        <p class="text-2xs text-slate-400 mt-0.5 leading-relaxed">Verifikasi data kehadiran harus diselesaikan sebelum jam terakhir.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
