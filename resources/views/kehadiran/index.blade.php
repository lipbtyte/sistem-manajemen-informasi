@extends('layouts.app')

@section('content')
<div x-data="{ 
    editModal: false, 
    currentKehadiran: null,
    deleteModal: false,
    deleteId: null
}" class="space-y-4">
    
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Absensi Kehadiran Guru</h1>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring kehadiran pengajar di kelas SMAN 23 Bandung.</p>
        </div>
        <div>
            <a href="{{ route('kehadiran.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-lg font-semibold text-xs hover:bg-black transition-all active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Tambah Data
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-3 rounded-xl border border-slate-100">
        <form action="{{ route('kehadiran.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" 
                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300 transition-all">
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Tanggal Akhir</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" 
                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300 transition-all">
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Filter Guru</label>
                <select name="guru_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300 transition-all">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_guru }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Filter Kelas</label>
                <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300 transition-all">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2 rounded-lg transition-all text-xs">
                    Terapkan
                </button>
                <a href="{{ route('kehadiran.index') }}" class="px-2.5 py-2 bg-white border border-slate-200 text-slate-400 hover:text-red-500 rounded-lg transition-all flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Jam</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Lama JP</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Guru</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Kelas</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Status Kehadiran</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Tugas</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($kehadiran as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-4 py-2.5">
                            <div class="text-xs font-semibold text-slate-800">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l') }}</div>
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-slate-900 text-white text-2xs font-bold">
                                {{ $item->jam_ke }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="inline-flex items-center justify-center px-2 h-6 rounded-md bg-indigo-50 text-indigo-600 text-2xs font-bold">
                                {{ $item->lama_jam ?? 1 }} JP
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="text-xs font-semibold text-slate-800">{{ $item->guru->nama_guru }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5">{{ $item->guru->kode_guru }}</div>
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="px-2 py-0.5 bg-slate-50 text-slate-600 rounded text-2xs font-semibold border border-slate-100">
                                {{ $item->kelas->nama_kelas }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            @php
                                $statusColors = [
                                    'Hadir' => 'bg-emerald-50 text-emerald-600',
                                    'Izin' => 'bg-amber-50 text-amber-600',
                                    'Sakit' => 'bg-blue-50 text-blue-600',
                                    'Alpa' => 'bg-red-50 text-red-600',
                                    'Mendampingi' => 'bg-indigo-50 text-indigo-600',
                                    'Tidak Hadir' => 'bg-rose-50 text-rose-600',
                                ];
                                $color = $statusColors[$item->status_kehadiran] ?? 'bg-slate-50 text-slate-600';
                            @endphp
                            <span class="px-2 py-0.5 {{ $color }} rounded text-2xs font-semibold">
                                {{ $item->status_kehadiran }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="text-xs font-semibold {{ $item->status_tugas == 'Ada' ? 'text-slate-800' : 'text-slate-400' }}">
                                {{ $item->status_tugas }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('kehadiran.create', ['edit' => $item->id]) }}" class="p-1.5 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-md transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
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
                                <p class="text-xs font-semibold text-slate-700">Data Tidak Ditemukan</p>
                                <p class="text-2xs text-slate-400">Gunakan kata kunci atau filter lain.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kehadiran->hasPages())
        <div class="px-4 py-3 border-t border-slate-50">
            {{ $kehadiran->links() }}
        </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <template x-if="deleteModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
            <div @click.away="deleteModal = false" class="bg-white rounded-xl p-5 max-w-sm w-full shadow-2xl text-center">
                <div class="w-10 h-10 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">Hapus Rekapan?</h3>
                <p class="text-xs text-slate-400 mb-4">Data kehadiran ini akan dihapus permanen.</p>
                <div class="flex gap-2">
                    <button @click="deleteModal = false" class="flex-1 py-2 bg-slate-100 text-slate-600 font-semibold rounded-lg text-xs hover:bg-slate-200">Batal</button>
                    <form :action="'{{ url('kehadiran') }}/' + deleteId" method="POST" class="flex-1">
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
