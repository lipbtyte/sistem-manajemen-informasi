@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('siswa.absensi.index') }}" class="bg-white p-2 rounded-lg border border-slate-100 hover:bg-slate-50 transition-all">
                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Input Absensi Kelas</h1>
                <p class="text-xs text-slate-500 mt-0.5">Rekap kehadiran siswa untuk <span class="text-slate-800 font-semibold">{{ $kelas->nama_kelas }}</span></p>
            </div>
        </div>
        <div class="bg-slate-50 border border-slate-100 px-3 py-1.5 rounded-lg flex flex-col items-end">
            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Status Data</p>
            <p class="text-xs font-semibold text-slate-700">Belum Disimpan</p>
        </div>
    </div>

    <form action="{{ route('siswa.absensi.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

        <!-- Settings Card -->
        <div class="bg-white rounded-xl border border-slate-100 p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 items-end">
                <div class="space-y-1">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Absensi</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-semibold text-slate-700">
                </div>

                <div class="space-y-1">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Jam Pelajaran Ke</label>
                    <select name="jam_ke" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-semibold text-slate-700">
                        @for($i=1; $i<=12; $i++)
                            <option value="{{ $i }}">Jam Ke-{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <div class="flex items-center gap-2 p-2.5 bg-slate-50 rounded-lg border border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-slate-900 flex items-center justify-center text-white text-xs font-bold">
                            {{ $siswas->count() }}
                        </div>
                        <div>
                            <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Total Siswa</p>
                            <p class="text-2xs font-semibold text-slate-600">Siap diproses</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Siswa Table -->
        <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Siswa</th>
                            <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-center">Status Kehadiran</th>
                            <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($siswas as $idx => $siswa)
                        <tr class="group hover:bg-slate-50/50 transition">
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-md bg-slate-100 flex items-center justify-center text-2xs font-bold text-slate-400 group-hover:bg-white group-hover:border group-hover:border-slate-100 transition">
                                        {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800">{{ $siswa->nama_siswa }}</p>
                                        <p class="text-2xs text-slate-400 mt-0.5">NIS: {{ $siswa->nis }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    @php
                                        $statuses = [
                                            'hadir' => ['label' => 'H', 'color' => 'bg-emerald-500'],
                                            'izin' => ['label' => 'I', 'color' => 'bg-blue-500'],
                                            'sakit' => ['label' => 'S', 'color' => 'bg-amber-500'],
                                            'alpa' => ['label' => 'A', 'color' => 'bg-rose-500']
                                        ];
                                    @endphp
                                    @foreach($statuses as $value => $meta)
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="absensi[{{ $siswa->id }}]" value="{{ $value }}" {{ $value == 'hadir' ? 'checked' : '' }} class="peer sr-only">
                                        <div class="w-9 h-9 rounded-lg border-2 border-slate-100 flex items-center justify-center text-xs font-bold text-slate-300 transition-all 
                                                    peer-checked:border-slate-900 peer-checked:text-slate-900 peer-checked:bg-slate-50
                                                    hover:border-slate-300">
                                            {{ $meta['label'] }}
                                        </div>
                                        <div class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full {{ $meta['color'] }} scale-0 peer-checked:scale-100 transition-transform border-2 border-white"></div>
                                    </label>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-2.5">
                                <input type="text" name="keterangan[{{ $siswa->id }}]" placeholder="..."
                                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-medium placeholder-slate-300">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 py-3 bg-slate-50/50 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-3">
                <div class="text-slate-500 flex items-center gap-2">
                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                    <p class="text-xs font-medium">Klik simpan untuk mengunci data absensi hari ini.</p>
                </div>
                <button type="submit" class="w-full md:w-auto bg-slate-900 hover:bg-black text-white font-semibold px-6 py-2.5 rounded-lg transition-all active:scale-95 flex items-center justify-center gap-2 text-xs">
                    Simpan Absensi Kelas
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
