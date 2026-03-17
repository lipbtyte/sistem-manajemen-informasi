@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Pengaturan Sistem</h1>
            <p class="text-xs text-slate-400 mt-1">Kelola data master dan konfigurasi aplikasi SMI.</p>
        </div>
    </div>

    <!-- Grid Modul -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        {{-- Manajemen Guru --}}
        <a href="{{ route('settings.guru') }}" class="group bg-white p-5 rounded-xl border border-slate-100 hover:shadow-lg hover:shadow-indigo-50 transition-all">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900">Manajemen Guru</h3>
                    <p class="text-2xs text-indigo-500 font-semibold mt-0.5">{{ $stats['guru'] }} Guru Terdaftar</p>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">Kelola data tenaga pendidik, mata pelajaran, dan informasi kepegawaian.</p>
                </div>
            </div>
        </a>

        {{-- Manajemen Kelas --}}
        <a href="{{ route('settings.kelas') }}" class="group bg-white p-5 rounded-xl border border-slate-100 hover:shadow-lg hover:shadow-emerald-50 transition-all">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900">Manajemen Kelas</h3>
                    <p class="text-2xs text-emerald-500 font-semibold mt-0.5">{{ $stats['kelas'] }} Unit Kelas</p>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">Kelola daftar kelas dan penempatan siswa.</p>
                </div>
            </div>
        </a>

        {{-- Manajemen Siswa --}}
        <a href="{{ route('settings.siswa') }}" class="group bg-white p-5 rounded-xl border border-slate-100 hover:shadow-lg hover:shadow-blue-50 transition-all">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900">Manajemen Murid</h3>
                    <p class="text-2xs text-blue-500 font-semibold mt-0.5">{{ $stats['siswa'] }} Siswa</p>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">Kelola data murid, NIS, dan penempatan kelas.</p>
                </div>
            </div>
        </a>

        {{-- Jadwal KBM --}}
        <a href="{{ route('settings.jadwal') }}" class="group bg-white p-5 rounded-xl border border-slate-100 hover:shadow-lg hover:shadow-amber-50 transition-all">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900">Jadwal KBM</h3>
                    <p class="text-2xs text-amber-500 font-semibold mt-0.5">{{ $stats['jadwal'] }} Jadwal</p>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">Atur jam pelajaran dan jadwal mengajar guru.</p>
                </div>
            </div>
        </a>

        {{-- Manajemen User --}}
        <a href="{{ route('settings.users') }}" class="group bg-white p-5 rounded-xl border border-slate-100 hover:shadow-lg hover:shadow-slate-100 transition-all">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900">Manajemen User</h3>
                    <p class="text-2xs text-slate-500 font-semibold mt-0.5">{{ $stats['users'] }} Pengguna</p>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">Kelola akun operator, hak akses & role.</p>
                </div>
            </div>
        </a>

        {{-- Audit Log --}}
        <a href="{{ route('admin.audit_logs') }}" class="group bg-white p-5 rounded-xl border border-slate-100 hover:shadow-lg hover:shadow-rose-50 transition-all">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-rose-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900">Audit & Log</h3>
                    <p class="text-2xs text-rose-500 font-semibold mt-0.5">Monitor Keamanan</p>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">Pantau aktivitas perubahan data oleh seluruh pengguna.</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
