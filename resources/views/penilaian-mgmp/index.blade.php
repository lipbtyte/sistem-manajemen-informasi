@extends('layouts.app')

@section('content')
<div x-data="{ showModal: false, editData: {} }" class="space-y-4">

    {{-- ═══ HEADER ═══ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Evaluasi Kinerja MGMP</h1>
            <p class="text-xs text-slate-500 mt-0.5">Penilaian Kelompok Mata Pelajaran (40% Hadir, 30% Siswa, 30% Admin)</p>
        </div>
        <div class="flex items-center gap-2">
            <form action="{{ route('penilaian-mgmp.sync') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg font-semibold text-xs transition-all active:scale-95 group shadow-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Sync Skor MGMP
                </button>
            </form>
        </div>
    </div>

    {{-- ═══ STATS ═══ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-white">
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 p-4 rounded-xl shadow-sm overflow-hidden relative">
             <div class="relative z-10">
                <p class="text-[10px] font-bold text-indigo-100 uppercase tracking-widest">Total MGMP</p>
                <p class="text-2xl font-black mt-1">{{ count($mgmpList) }}</p>
             </div>
             <div class="absolute -right-2 -bottom-2 opacity-10"><svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" /></svg></div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm text-slate-900">
            <p class="text-[10px] font-bold text-slate-400 font-mono uppercase tracking-widest leading-none">Skor Tertinggi</p>
            <p class="text-2xl font-black mt-1 text-emerald-600">{{ $penilaian->max('skor_akhir') ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm text-slate-900">
            <p class="text-[10px] font-bold text-slate-400 font-mono uppercase tracking-widest leading-none">Sudah Dinilai</p>
            <p class="text-2xl font-black mt-1">{{ $penilaian->count() }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm text-slate-900">
             <p class="text-[10px] font-bold text-slate-400 font-mono uppercase tracking-widest leading-none">Rata-Rata Bulan Ini</p>
             <p class="text-2xl font-black mt-1 text-indigo-600">{{ round($penilaian->avg('skor_akhir') ?? 0, 1) }}</p>
        </div>
    </div>

    {{-- ═══ FILTER ═══ --}}
    <div class="bg-white p-3 rounded-xl border border-slate-100 shadow-sm">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase">Periode:</label>
                <select name="bulan" class="bg-slate-50 border-none rounded-lg text-xs font-semibold py-2 px-4 focus:ring-1 focus:ring-slate-400">
                    @foreach($bulanList as $k => $v) <option value="{{ $k }}" {{ $bulan == $k ? 'selected' : '' }}>{{ $v }}</option> @endforeach
                </select>
                <select name="tahun" class="bg-slate-50 border-none rounded-lg text-xs font-semibold py-2 px-4 focus:ring-1 focus:ring-slate-400">
                    @for($y = now()->year; $y >= 2024; $y--) <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option> @endfor
                </select>
            </div>
            <div class="h-6 w-px bg-slate-100 mx-2"></div>
            <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-bold hover:bg-black transition-all active:scale-95">Filter</button>
            <a href="{{ route('penilaian-mgmp.index') }}" class="text-xs text-slate-400 hover:text-slate-600 font-medium ml-auto">Reset Semua</a>
        </form>
    </div>

    {{-- ═══ DATA CARDS ═══ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($penilaian as $item)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all group overflow-hidden flex flex-col h-full">
            <div class="p-5 border-b border-slate-50 relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-slate-50 rounded-full group-hover:scale-150 transition-transform duration-700 opacity-50"></div>
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 leading-tight">{{ $item->mgmp->nama_mapel }}</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">{{ $item->mgmp->deskripsi ?? 'Kelompok Mapel' }}</p>
                    </div>
                    @php
                        $badgeStyle = match($item->predikat) {
                            'Sangat Aktif' => 'bg-emerald-50 text-emerald-600',
                            'Aktif'        => 'bg-indigo-50 text-indigo-600',
                            default        => 'bg-slate-50 text-slate-500',
                        };
                    @endphp
                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $badgeStyle }}">{{ $item->predikat }}</span>
                </div>
            </div>
            <div class="p-5 flex flex-col flex-1">
                <div class="grid grid-cols-3 gap-3 mb-6">
                    <div class="text-center">
                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-1">Hadir (40%)</p>
                        <p class="text-sm font-black text-slate-800">{{ $item->skor_kehadiran }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-1">Siswa (30%)</p>
                        <p class="text-sm font-black text-slate-800">{{ $item->skor_siswa }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-1">Admin (30%)</p>
                        <p class="text-sm font-black text-slate-800">{{ $item->skor_administrasi }}</p>
                    </div>
                </div>
                
                <div class="flex items-center justify-between mt-auto">
                    <div>
                        <p class="text-[9px] font-bold text-slate-400 uppercase">Nilai Kolektif</p>
                        <p class="text-2xl font-black text-indigo-600 leading-none mt-1">{{ $item->skor_akhir }}</p>
                    </div>
                    <div class="flex gap-2">
                        @if(in_array(auth()->user()->role, ['admin', 'manajemen_guru', 'guru_penilai']))
                        <button @click="showModal = true; editData = {
                            id: {{ $item->id }},
                            nama: '{{ addslashes($item->mgmp->nama_mapel) }}',
                            mgmp_id: {{ $item->mgmp_id }},
                            skor_siswa: {{ $item->skor_siswa }},
                            skor_admin: {{ $item->skor_administrasi }},
                            catatan: '{{ addslashes($item->catatan) }}'
                        }" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-slate-900 hover:text-white flex items-center justify-center transition-all">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        @endif
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('penilaian-mgmp.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus penilaian MGMP ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-400 hover:bg-rose-600 hover:text-white flex items-center justify-center transition-all">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center bg-white rounded-3xl border border-dashed border-slate-200">
             <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
             </div>
             <p class="text-sm font-black text-slate-800 uppercase tracking-tighter">Data MGMP Kosong</p>
             <p class="text-[10px] text-slate-400 mt-1 max-w-xs mx-auto">Klik sinkronisasi untuk memuat skor kehadiran guru-guru berdasarkan kelompok matapelajaran mereka.</p>
        </div>
        @endforelse
    </div>

    {{-- ═══ MODAL INPUT ═══ --}}
    <div x-show="showModal" x-transition class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="showModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-indigo-600 px-6 py-6 text-white text-center">
                 <h3 class="text-lg font-black tracking-tight" x-text="'Penilaian ' + editData.nama"></h3>
                 <p class="text-[10px] text-indigo-200 font-bold uppercase tracking-widest mt-1">Input Skor Manual (Siswa & Admin)</p>
            </div>
            
            <form action="{{ route('penilaian-mgmp.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="mgmp_id" :value="editData.mgmp_id">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">

                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Skor Penilaian Siswa (30%)</label>
                        <input type="number" name="skor_siswa" x-model="editData.skor_siswa" min="0" max="100" step="0.01" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-indigo-500 transition-all">
                        <p class="text-[9px] text-slate-400 mt-1 italic pl-1">Input oleh Sekretaris Kelas (Student Assessment)</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Skor Administrasi MGMP (30%)</label>
                        <input type="number" name="skor_administrasi" x-model="editData.skor_admin" min="0" max="100" step="0.01" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-indigo-500 transition-all">
                        <p class="text-[9px] text-slate-400 mt-1 italic pl-1">Input oleh Guru Penilai / Manajemen</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Komentar / Feedback</label>
                        <textarea name="catatan" x-model="editData.catatan" rows="3"
                                  class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all resize-none"></textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button" @click="showModal = false" class="flex-1 py-3 text-xs font-bold text-slate-400 hover:text-slate-600 transition-all">Batal</button>
                    <button type="submit" class="flex-[3] bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 rounded-2xl text-xs shadow-lg shadow-indigo-100 transition-all active:scale-95">Simpan Data MGMP</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
