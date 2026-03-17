@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Dashboard Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Riwayat dan statistik kehadiran guru untuk kelas ini.</p>
        </div>
        <a href="{{ route('kehadiran.create') }}" class="inline-flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-lg font-semibold text-xs hover:bg-black transition-all active:scale-95">
            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
            Catat Kehadiran
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="bg-white rounded-xl p-4 border border-slate-100">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Total Hadir</p>
                    <p class="text-xl font-bold text-slate-900">{{ $stats['Hadir'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-slate-100">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-rose-50 text-rose-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Tidak Hadir</p>
                    <p class="text-xl font-bold text-slate-900">{{ $stats['Tidak Hadir'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-slate-100">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-indigo-50 text-indigo-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
                <div>
                    <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Mendampingi</p>
                    <p class="text-xl font-bold text-slate-900">{{ $stats['Mendampingi'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-50 flex flex-col md:flex-row items-center justify-between gap-3">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Riwayat Kehadiran</h3>
            <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap gap-2">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" 
                    class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold focus:ring-1 focus:ring-slate-300">
                
                <select name="guru_id" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_guru }}</option>
                    @endforeach
                </select>

                <div class="flex gap-1">
                    <button type="submit" class="bg-slate-900 text-white px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-black transition">
                        Filter
                    </button>
                    <a href="{{ url()->current() }}" class="px-3 py-1.5 bg-slate-100 text-slate-500 rounded-lg text-xs font-semibold hover:bg-slate-200 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Guru</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($history as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-4 py-2.5 text-xs font-semibold text-slate-700">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="text-xs font-semibold text-slate-800">{{ $item->guru->nama_guru }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5">Jam {{ $item->jam_ke }}</div>
                        </td>
                        <td class="px-4 py-2.5">
                            @php
                                $sColor = match($item->status_kehadiran) {
                                    'Hadir' => 'bg-emerald-50 text-emerald-600',
                                    'Mendampingi' => 'bg-indigo-50 text-indigo-600',
                                    default => 'bg-rose-50 text-rose-600'
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $sColor }}">
                                {{ $item->status_kehadiran }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">
                            {{ $item->keterangan ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada riwayat kehadiran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 bg-slate-50/50 border-t border-slate-100">
            {{ $history->links() }}
        </div>
    </div>
</div>
@endsection
