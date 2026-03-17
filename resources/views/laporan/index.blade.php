@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Laporan Rekap Siswa</h1>
        <p class="text-xs text-slate-500 mt-0.5">Analisis dan pantau riwayat kehadiran siswa secara menyeluruh.</p>
    </div>

    <!-- Filter Card -->
    <div class="bg-white rounded-xl border border-slate-100 p-3">
        <form action="{{ route('laporan.index') }}" method="GET" class="space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <!-- Unit Kelas -->
                <div class="space-y-1">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Unit Kelas</label>
                    @if(auth()->user()->role === 'sekretaris_kelas')
                        <input type="text" value="{{ auth()->user()->kelas->nama_kelas ?? 'Tanpa Kelas' }}" class="w-full bg-slate-100 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-500 cursor-not-allowed" disabled>
                    @else
                        <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <!-- Rentang Tanggal -->
                <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-center gap-3 pt-2 border-t border-slate-50">
                <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Ditemukan {{ $absensiSiswa->total() }} Record</p>
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('laporan.index', array_merge(request()->query(), ['action' => 'export'])) }}" class="px-3 py-2 bg-emerald-50 text-emerald-600 rounded-lg text-2xs font-semibold hover:bg-emerald-500 hover:text-white transition-all flex items-center gap-1.5 border border-emerald-100">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export
                    </a>
                    <button type="submit" class="flex-1 sm:flex-none bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all active:scale-95">
                        Filter Data
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div x-data="{ deleteModal: false, deleteId: null }" class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-center">Kelas</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Keterangan</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($absensiSiswa as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-4 py-2.5">
                            <div class="text-xs font-semibold text-slate-800">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5">{{ $item->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="text-xs font-semibold text-slate-800">{{ $item->siswa->nama_siswa }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5">NIS: {{ $item->siswa->nis }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold bg-slate-50 text-slate-600 border border-slate-100">
                                {{ $item->kelas->nama_kelas }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            @php
                                $statusStyle = match($item->status) {
                                    'hadir' => 'bg-emerald-50 text-emerald-600',
                                    'izin'  => 'bg-blue-50 text-blue-600',
                                    'sakit' => 'bg-amber-50 text-amber-600',
                                    'alpa'  => 'bg-rose-50 text-rose-600',
                                    default => 'bg-slate-50 text-slate-500'
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $statusStyle }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            <p class="text-xs text-slate-500 max-w-[180px] truncate">{{ $item->keterangan ?: '—' }}</p>
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-md bg-slate-50 text-slate-500 flex items-center justify-center text-2xs font-bold uppercase border border-slate-100">
                                    {{ substr($item->creator->name ?? 'SY', 0, 2) }}
                                </div>
                                <div class="text-2xs font-semibold text-slate-600 truncate max-w-[60px]">{{ $item->creator->name ?? 'System' }}</div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center mb-2">
                                    <svg class="h-5 w-5 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </div>
                                <p class="text-xs font-semibold text-slate-700">Data Tidak Ditemukan</p>
                                <p class="text-2xs text-slate-400 mt-0.5">Belum ada data absensi siswa yang cocok filter.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($absensiSiswa->hasPages())
        <div class="px-4 py-3 border-t border-slate-50">
            {{ $absensiSiswa->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
