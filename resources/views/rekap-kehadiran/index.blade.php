@extends('layouts.app')

@section('content')
<div x-data="{ 
    editModal: false, 
    deleteModal: false, 
    editData: {},
    deleteId: null
}" class="space-y-4">

    {{-- ═══ HEADER ═══ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Rekap Kehadiran Guru</h1>
            <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Rekap Per Pekan · Perbandingan Kehadiran vs Jadwal Mengajar
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('rekap-kehadiran.export', request()->query()) }}" 
               class="inline-flex items-center gap-2 bg-white hover:bg-emerald-600 hover:text-white text-slate-700 border border-slate-200 px-3.5 py-2 rounded-lg font-semibold text-xs transition-all group">
                <svg class="h-4 w-4 text-slate-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </a>
            <form action="{{ route('rekap-kehadiran.sync') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="minggu_ke" value="{{ $mingguKe }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg font-semibold text-xs transition-all active:scale-95 group">
                    <svg class="h-4 w-4 group-hover:rotate-180 transition-transform duration-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" /></svg>
                    Sinkronkan
                </button>
            </form>
        </div>
    </div>

    {{-- ═══ STAT CARDS ═══ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-slate-900 p-4 rounded-xl text-white">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Total Guru</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['total_guru'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Rata-Rata</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['rata_rata'] }}%</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-emerald-500 uppercase tracking-wider">Tertinggi</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['tertinggi'] }}%</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-rose-400 uppercase tracking-wider">Terendah</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">{{ $stats['terendah'] }}%</p>
        </div>
    </div>

    <div class="bg-white p-3 rounded-xl border border-slate-100">
        <form action="{{ route('rekap-kehadiran.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Minggu Ke</label>
                <select name="minggu_ke" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Pekan</option>
                    @foreach($daftarMinggu as $minggu)
                        <option value="{{ $minggu['minggu_ke'] }}" {{ request('minggu_ke') == $minggu['minggu_ke'] ? 'selected' : '' }}>
                            {{ $minggu['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Guru</label>
                <select name="guru_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_guru }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Mata Pelajaran</label>
                <select name="mata_pelajaran" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Mapel</option>
                    @foreach($mataPelajaranList as $mapel)
                        <option value="{{ $mapel }}" {{ request('mata_pelajaran') == $mapel ? 'selected' : '' }}>{{ $mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Kelas</label>
                <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            {{-- v2.3: Filter Tanggal Mulai & Akhir --}}
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" 
                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Tanggal Akhir</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" 
                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Tahun</label>
                <select name="tahun" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    @for($y = now()->year; $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2 rounded-lg transition-all text-xs">Terapkan</button>
                <a href="{{ route('rekap-kehadiran.index') }}" class="px-2.5 py-2 bg-white border border-slate-200 text-slate-400 hover:text-red-500 rounded-lg transition-all flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            </div>
        </form>
    </div>

    {{-- ═══ DATA TABLE ═══ --}}
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Guru</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Mapel</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Pekan</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Jam Wajib</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Jam Hadir</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Persentase</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                        <th class="px-4 py-2.5 text-right text-2xs font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($rekap as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-2xs font-bold text-slate-400 uppercase group-hover:bg-slate-900 group-hover:text-white transition-all">
                                    {{ substr($item->guru->nama_guru ?? '-', 0, 2) }}
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-800">{{ $item->guru->nama_guru ?? '-' }}</div>
                                    <div class="text-2xs text-slate-400 mt-0.5">{{ $item->guru->kode_guru ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="text-xs font-medium text-slate-600">{{ $item->guru->mata_pelajaran ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <div class="text-xs font-bold text-slate-800">Pekan {{ $item->minggu_ke }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5">
                                {{ $item->tanggal_mulai->format('d M') }} - {{ $item->tanggal_selesai->format('d M') }}
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-slate-100 text-slate-700 text-xs font-bold">
                                {{ $item->total_jam_wajib }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-slate-900 text-white text-xs font-bold">
                                {{ $item->total_jam_hadir }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <div class="text-xs font-bold text-slate-800">{{ $item->persentase_kehadiran }}%</div>
                            <div class="w-14 h-1.5 bg-slate-100 rounded-full mx-auto mt-1 overflow-hidden">
                                <div class="h-full bg-{{ $item->badge_color }}-500 rounded-full transition-all" style="width: {{ min(100, $item->persentase_kehadiran) }}%"></div>
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            @php
                                $catStyle = match($item->kategori) {
                                    'Sangat Baik'    => 'bg-emerald-50 text-emerald-600',
                                    'Baik'           => 'bg-indigo-50 text-indigo-600',
                                    'Cukup'          => 'bg-amber-50 text-amber-600',
                                    default          => 'bg-rose-50 text-rose-600',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $catStyle }}">{{ $item->kategori }}</span>
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button @click="editModal = true; editData = { id: {{ $item->id }}, nama: '{{ $item->guru->nama_guru ?? '' }}', jam_wajib: {{ $item->total_jam_wajib }}, jam_hadir: {{ $item->total_jam_hadir }} }" 
                                        class="p-1.5 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-md transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="deleteModal = true; deleteId = {{ $item->id }}" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <div class="w-10 h-10 bg-slate-50 flex items-center justify-center rounded-xl text-slate-200">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 00-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                <p class="text-xs font-semibold text-slate-700">Belum Ada Data Rekap</p>
                                <p class="text-2xs text-slate-400">Klik "Sinkronkan" untuk menghitung rekap kehadiran pekan ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rekap->hasPages())
        <div class="px-4 py-3 border-t border-slate-50">
            {{ $rekap->links() }}
        </div>
        @endif
    </div>

    {{-- ═══ EDIT MODAL ═══ --}}
    <template x-if="editModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
            <div @click.away="editModal = false" class="bg-white rounded-xl max-w-md w-full shadow-2xl overflow-hidden">
                <form :action="'{{ url('rekap-kehadiran') }}/' + editData.id" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Edit Rekap Kehadiran</h3>
                                <p class="text-2xs font-semibold text-slate-500 uppercase tracking-wider mt-0.5" x-text="editData.nama"></p>
                            </div>
                            <button type="button" @click="editModal = false" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 transition-all">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div class="space-y-3">
                            <div class="space-y-1">
                                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Total Jam Wajib</label>
                                <input type="number" name="total_jam_wajib" x-model="editData.jam_wajib" min="0" required
                                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2.5 text-sm font-bold text-slate-900 focus:ring-1 focus:ring-slate-300">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Total Jam Hadir</label>
                                <input type="number" name="total_jam_hadir" x-model="editData.jam_hadir" min="0" required
                                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2.5 text-sm font-bold text-slate-900 focus:ring-1 focus:ring-slate-300">
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-5 py-3 border-t border-slate-100 flex gap-2">
                        <button type="button" @click="editModal = false" class="flex-1 bg-white border border-slate-200 text-slate-500 font-semibold py-2 rounded-lg text-xs">Batal</button>
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-black text-white font-semibold py-2 rounded-lg text-xs active:scale-95 transition-all">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- ═══ DELETE MODAL ═══ --}}
    <template x-if="deleteModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
            <div @click.away="deleteModal = false" class="bg-white rounded-xl p-5 max-w-sm w-full shadow-2xl text-center">
                <div class="w-10 h-10 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">Hapus Data Rekap?</h3>
                <p class="text-xs text-slate-400 mb-4">Data rekap kehadiran ini akan dihapus permanen.</p>
                <div class="flex gap-2">
                    <button @click="deleteModal = false" class="flex-1 py-2 bg-slate-100 text-slate-600 font-semibold rounded-lg text-xs hover:bg-slate-200">Batal</button>
                    <form :action="'{{ url('rekap-kehadiran') }}/' + deleteId" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 bg-rose-600 text-white font-semibold rounded-lg text-xs hover:bg-rose-700">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
