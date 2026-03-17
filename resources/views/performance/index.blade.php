@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Penilaian Kinerja</h1>
            <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-900 animate-pulse"></span>
                Periode Aktif: <span class="text-slate-800 font-semibold uppercase tracking-wider">{{ $periode }}</span>
            </p>
        </div>
        <form action="{{ route('performance.sync') }}" method="POST">
            @csrf
            <input type="hidden" name="periode" value="{{ $periode }}">
            <button type="submit" class="inline-flex items-center gap-2 bg-white hover:bg-slate-900 hover:text-white text-slate-700 border border-slate-200 px-4 py-2 rounded-lg font-semibold text-xs transition-all active:scale-95 group">
                <svg class="h-4 w-4 text-slate-400 group-hover:text-white group-hover:rotate-180 transition-all duration-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" /></svg>
                Sinkronkan
            </button>
        </form>
    </div>

    <!-- Score Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="bg-slate-900 p-4 rounded-xl text-white relative overflow-hidden">
            <p class="text-2xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Core Indicator</p>
            <div class="flex items-end gap-2">
                <p class="text-3xl font-bold leading-none">50%</p>
                <p class="text-xs font-semibold text-slate-400 mb-0.5">Kehadiran</p>
            </div>
            <p class="text-2xs mt-3 text-slate-400 leading-relaxed">Persentase kehadiran tatap muka dari data piket harian.</p>
        </div>
        
        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Manual Review</p>
            <div class="flex items-end gap-2">
                <p class="text-3xl font-bold text-slate-900 leading-none">30%</p>
                <p class="text-xs font-semibold text-slate-400 mb-0.5">Observasi</p>
            </div>
            <p class="text-2xs mt-3 text-slate-400 leading-relaxed">Penilaian kualitatif dari tim manajemen.</p>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-100">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-2">External Input</p>
            <div class="flex items-end gap-2">
                <p class="text-3xl font-bold text-slate-900 leading-none">20%</p>
                <p class="text-xs font-semibold text-slate-400 mb-0.5">Siswa</p>
            </div>
            <p class="text-2xs mt-3 text-slate-400 leading-relaxed">Kehadiran siswa pada kelas yang diampu.</p>
        </div>
    </div>

    <!-- Main Table -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Identitas Guru</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Kehadiran</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Observasi</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Final</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Predikat</th>
                        <th class="px-4 py-2.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($gurus as $guru)
                        @php $penilaian = $guru->penilaianKinerja->first(); @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-2xs font-bold text-slate-400 uppercase group-hover:bg-slate-900 group-hover:text-white transition-all">
                                        {{ substr($guru->nama_guru, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-slate-800">{{ $guru->nama_guru }}</div>
                                        <div class="text-2xs text-slate-400 mt-0.5">{{ $guru->mata_pelajaran }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <div class="text-xs font-semibold text-slate-700">{{ $penilaian ? $penilaian->skor_kehadiran : 0 }}%</div>
                                <div class="w-12 h-1 bg-slate-100 rounded-full mx-auto mt-1 overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $penilaian ? $penilaian->skor_kehadiran : 0 }}%"></div>
                                </div>
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="text-xs font-semibold {{ $penilaian && $penilaian->skor_observasi ? 'text-slate-800' : 'text-slate-300' }}">
                                    {{ $penilaian && $penilaian->skor_observasi ? $penilaian->skor_observasi : '—' }}
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="text-xs font-semibold {{ $penilaian && $penilaian->skor_siswa ? 'text-slate-800' : 'text-slate-300' }}">
                                    {{ $penilaian && $penilaian->skor_siswa ? $penilaian->skor_siswa . '%' : '—' }}
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <div class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-900 text-white text-xs font-bold">
                                    {{ $penilaian ? round($penilaian->skor_final) : 0 }}
                                </div>
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                 @if($penilaian && $penilaian->predikat !== 'Belum Dinilai')
                                    @php
                                        $predStyle = match($penilaian->predikat) {
                                            'Sangat Baik' => 'bg-emerald-50 text-emerald-600',
                                            'Baik'        => 'bg-indigo-50 text-indigo-600',
                                            'Cukup'       => 'bg-amber-50 text-amber-600',
                                            default       => 'bg-rose-50 text-rose-600'
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $predStyle }}">
                                        {{ $penilaian->predikat }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-2xs font-semibold text-slate-300 bg-slate-50 border border-slate-100">
                                        Belum Dinilai
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-end">
                                <button onclick="openModal('modal{{ $guru->id }}')" class="bg-white border border-slate-200 hover:border-slate-900 hover:bg-slate-900 hover:text-white px-3 py-1.5 rounded-lg text-2xs font-semibold transition-all">
                                    Evaluate
                                </button>
                            </td>
                        </tr>

                        <!-- Modal -->
                        <div id="modal{{ $guru->id }}" class="fixed inset-0 z-[100] hidden overflow-y-auto" role="dialog" aria-modal="true">
                            <div class="flex items-center justify-center min-h-screen p-4">
                                <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal{{ $guru->id }}')"></div>
                                <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
                                    <form action="{{ route('performance.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="guru_id" value="{{ $guru->id }}">
                                        <input type="hidden" name="periode" value="{{ $periode }}">
                                        
                                        <div class="p-5">
                                            <div class="flex items-center justify-between mb-4">
                                                <div>
                                                    <h3 class="text-sm font-bold text-slate-900">Evaluasi Kinerja</h3>
                                                    <p class="text-2xs font-semibold text-slate-500 uppercase tracking-wider mt-0.5">{{ $guru->nama_guru }}</p>
                                                </div>
                                                <button type="button" onclick="closeModal('modal{{ $guru->id }}')" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 transition-all">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                            
                                            <div class="space-y-3">
                                                <div class="space-y-1">
                                                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Skor Observasi Manual (0 - 100)</label>
                                                    <input type="number" name="skor_observasi" step="0.01" max="100" placeholder="Contoh: 85.50"
                                                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2.5 text-sm font-bold text-slate-900 focus:ring-1 focus:ring-slate-300 placeholder-slate-200" 
                                                           value="{{ $penilaian ? $penilaian->skor_observasi : '' }}" required>
                                                </div>
                                                <div class="space-y-1">
                                                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Catatan & Rekomendasi</label>
                                                    <textarea name="catatan_observasi" rows="3" placeholder="Berikan feedback..."
                                                              class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 focus:ring-1 focus:ring-slate-300 placeholder-slate-200">{{ $penilaian ? $penilaian->catatan_observasi : '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-slate-50/50 px-5 py-3 border-t border-slate-100 flex gap-2">
                                            <button type="button" onclick="closeModal('modal{{ $guru->id }}')" class="flex-1 bg-white border border-slate-200 text-slate-500 font-semibold py-2 rounded-lg text-xs">Batal</button>
                                            <button type="submit" class="flex-1 bg-slate-900 hover:bg-black text-white font-semibold py-2 rounded-lg text-xs active:scale-95 transition-all">Simpan PKG</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
</script>
@endsection
