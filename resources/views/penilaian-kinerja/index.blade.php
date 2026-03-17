@extends('layouts.app')

@section('content')
<div x-data="{ 
    showModal: false, 
    editData: {}, 
    windowAktif: {{ $windowAktif ? 'true' : 'false' }},
    isAdmin: {{ auth()->user()->role === 'admin' ? 'true' : 'false' }} 
}" class="space-y-4">

    {{-- ═══ HEADER ═══ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Penilaian Kinerja Guru</h1>
            <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                <span class="inline-block w-1.5 h-1.5 rounded-full {{ $windowAktif ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300' }}"></span>
                Sistem Penilaian Bulanan (50% Hadir, 30% Admin, 20% Manaj)
                @if(!$windowAktif)
                    <span class="bg-amber-50 text-amber-600 px-1.5 py-0.5 rounded text-[10px] font-bold ml-1 border border-amber-100">Jendela Input Tutup</span>
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('penilaian-kinerja.export', request()->query()) }}" 
               class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3.5 py-2 rounded-lg font-semibold text-xs transition-all">
                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export
            </a>
            <form action="{{ route('penilaian-kinerja.sync') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg font-semibold text-xs transition-all active:scale-95 group">
                    <svg class="h-4 w-4 group-hover:rotate-180 transition-transform duration-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" /></svg>
                    Sync Hadir
                </button>
            </form>
        </div>
    </div>

    {{-- ═══ STATS ═══ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Dinilai</p>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-black text-slate-900">{{ $stats['total'] }}</span>
                <span class="text-xs text-slate-400 font-medium">Guru</span>
            </div>
        </div>
        <div class="bg-indigo-600 p-4 rounded-xl shadow-md text-white">
            <p class="text-[10px] font-bold text-indigo-200 uppercase tracking-widest">Rata-Rata Skor</p>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-black">{{ $stats['rata_rata'] }}</span>
                <span class="text-xs text-indigo-200 font-medium">/ 100</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Skor Tertinggi</p>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-black text-emerald-600">{{ $stats['tertinggi'] }}</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-bold text-rose-400 uppercase tracking-widest">Skor Terendah</p>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-black text-rose-600">{{ $stats['terendah'] }}</span>
            </div>
        </div>
    </div>

    {{-- ═══ FILTER ═══ --}}
    <div class="bg-white p-3 rounded-xl border border-slate-100 shadow-sm">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Bulan</label>
                <select name="bulan" class="w-full bg-slate-50 border-none rounded-lg text-xs font-semibold py-2.5 focus:ring-2 focus:ring-slate-900 transition-all cursor-pointer">
                    @foreach($bulanList as $k => $v)
                        <option value="{{ $k }}" {{ $bulan == $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Tahun</label>
                <select name="tahun" class="w-full bg-slate-50 border-none rounded-lg text-xs font-semibold py-2.5 focus:ring-2 focus:ring-slate-900 transition-all cursor-pointer">
                    @for($y = now()->year; $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Cari Guru</label>
                <select name="guru_id" class="w-full bg-slate-50 border-none rounded-lg text-xs font-semibold py-2.5 focus:ring-2 focus:ring-slate-900 transition-all cursor-pointer">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_guru }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 rounded-lg text-xs transition-all">Terapkan Filter</button>
            </div>
        </form>
    </div>

    {{-- ═══ DATA TABLE ═══ --}}
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-5 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Guru & Info</th>
                        <th class="px-5 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Bobot: Hadir (50%)</th>
                        <th class="px-5 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Admin (30%)</th>
                        <th class="px-5 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Manaj (20%)</th>
                        <th class="px-5 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Skor Akhir</th>
                        <th class="px-5 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($penilaian as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-[11px] font-black text-slate-400 uppercase group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                    {{ substr($item->guru->nama_guru ?? '-', 0, 2) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-slate-900">{{ $item->guru->nama_guru ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium">Mapel: {{ $item->guru->mata_pelajaran ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <div class="text-sm font-black text-slate-900">{{ $item->skor_kehadiran }}</div>
                            <div class="w-12 h-1 bg-slate-100 rounded-full mx-auto mt-1 overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $item->skor_kehadiran }}%"></div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <div class="text-sm font-black text-slate-900">{{ $item->skor_administrasi_avg }}</div>
                            <div class="text-[10px] text-slate-400 mt-0.5">Oleh: {{ $item->penilai->name ?? 'System' }}</div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($item->skor_manajemen_avg === null)
                                <span class="bg-slate-50 text-slate-400 px-2 py-0.5 rounded text-[10px] font-bold tracking-tight">N/A (-> Admin 50%)</span>
                            @else
                                <div class="text-sm font-black text-slate-900">{{ $item->skor_manajemen_avg }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center">
                            @php
                                $badge = match($item->predikat) {
                                    'Sangat Baik' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
                                    'Baik'        => 'bg-indigo-50 text-indigo-600 ring-indigo-100',
                                    'Cukup'       => 'bg-amber-50 text-amber-600 ring-amber-100',
                                    default       => 'bg-rose-50 text-rose-600 ring-rose-100',
                                };
                            @endphp
                            <div class="text-lg font-black text-slate-900">{{ $item->skor_akhir }}</div>
                            <span class="inline-block px-2 py-0.5 rounded text-[9px] font-black uppercase ring-1 {{ $badge }} mt-0.5">{{ $item->predikat }}</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                @if($windowAktif || auth()->user()->role === 'admin')
                                <button @click="showModal = true; editData = { 
                                    id: {{ $item->id }}, 
                                    guru_id: {{ $item->guru_id }}, 
                                    nama: '{{ addslashes($item->guru->nama_guru) }}', 
                                    skor_admin: {{ $item->skor_administrasi_avg }}, 
                                    skor_manaj: {{ $item->skor_manajemen_avg ?? 'null' }}, 
                                    catatan: '{{ addslashes($item->catatan) }}' 
                                }" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                @endif
                                @if(auth()->user()->role === 'admin')
                                <form action="{{ route('penilaian-kinerja.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus penilaian ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                             <svg class="mx-auto h-8 w-8 opacity-20 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                             <p class="text-xs font-semibold">Belum Ada Data Penilaian</p>
                             <p class="text-[10px]">Silakan klik "Sync Hadir" atau masuk ke jendela input (H-3 akhir bulan).</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($penilaian->hasPages())
        <div class="px-5 py-4 border-t border-slate-50 bg-slate-50/20">
            {{ $penilaian->links() }}
        </div>
        @endif
    </div>

    {{-- ═══ MODAL INPUT/EDIT ═══ --}}
    <div x-show="showModal" x-transition class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display:none">
        <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-100">
            <div class="bg-slate-900 px-6 py-5 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-black tracking-tight" x-text="editData.id ? 'Edit Penilaian' : 'Input Penilaian'"></h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1" x-text="editData.nama"></p>
                    </div>
                    <button @click="showModal = false" class="p-2 hover:bg-white/10 rounded-xl transition-all"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
            </div>

            <form action="{{ route('penilaian-kinerja.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="guru_id" :value="editData.guru_id">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Skor Administrasi</label>
                            <input type="number" name="skor_administrasi_avg" x-model="editData.skor_admin" min="0" max="100" step="0.01" required
                                   class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-slate-900 transition-all">
                            <p class="text-[9px] text-slate-400 font-medium italic">* Bobot 30% (atau 50% jika manaj kosong)</p>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Skor Manajemen (Opsional)</label>
                            <input type="number" name="skor_manajemen_avg" x-model="editData.skor_manaj" min="0" max="100" step="0.01"
                                   class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-slate-900 transition-all" placeholder="Kosongkan jika N/A">
                            <p class="text-[9px] text-slate-400 font-medium italic">* Bobot 20%</p>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Catatan Evaluasi</label>
                        <textarea name="catatan" x-model="editData.catatan" rows="3" 
                                  class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-xs font-medium text-slate-700 focus:ring-2 focus:ring-slate-900 transition-all resize-none" 
                                  placeholder="Berikan masukan konstruktif untuk guru..."></textarea>
                    </div>

                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 flex items-start gap-3">
                        <svg class="h-5 w-5 text-indigo-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-[10px] text-indigo-700 leading-relaxed font-medium">
                            <strong>Info:</strong> Skor kehadiran disinkronkan otomatis dari rekap absensi harian (50%). Pastikan absensi bulan {{ $bulanList[$bulan] }} sudah lengkap sebelum menyimpan penilaian akhir.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button" @click="showModal = false" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3 rounded-xl text-xs transition-all">Batal</button>
                    <button type="submit" class="flex-[2] bg-slate-900 hover:bg-black text-white font-black py-3 rounded-xl text-xs shadow-lg shadow-slate-200 active:scale-95 transition-all">Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
