@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Riwayat Absensi Siswa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring kehadiran harian siswa per kelas.</p>
        </div>
        @if(in_array(auth()->user()->role, ['admin', 'sekretaris_kelas']))
        <div x-data="{ showPicker: false }" class="relative">
            @if(auth()->user()->role === 'sekretaris_kelas')
                <a href="{{ route('siswa.absensi.create') }}" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg font-semibold text-xs transition-all active:scale-95">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                    Catat Absensi
                </a>
            @else
                <button @click="showPicker = !showPicker" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg font-semibold text-xs transition-all active:scale-95">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                    Catat Absensi
                </button>
                <div x-show="showPicker" @click.away="showPicker = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 p-2 z-50">
                    <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider px-2 mb-1">Pilih Kelas</p>
                    <div class="space-y-0.5 max-h-48 overflow-y-auto sidebar-scroll">
                        @foreach($kelas as $k)
                            <a href="{{ route('siswa.absensi.create', ['kelas_id' => $k->id]) }}" class="block px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-all">
                                {{ $k->nama_kelas }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl border border-slate-100 p-3">
        <form action="{{ route('siswa.absensi.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Rentang Tanggal</label>
                <div class="flex items-center gap-2">
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    <span class="text-slate-300 text-xs">—</span>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                </div>
            </div>

            @if(auth()->user()->role !== 'sekretaris_kelas')
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Unit Kelas</label>
                <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Status</option>
                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alpa" {{ request('status') == 'alpa' ? 'selected' : '' }}>Alpa</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all active:scale-95">
                    Filter
                </button>
                <a href="{{ route('siswa.absensi.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-500 p-2 rounded-lg transition-all">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" /></svg>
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
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Waktu</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-center">Kelas</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Jam</th>
                        <th class="px-4 py-2.5 text-center text-2xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Petugas</th>
                        <th class="px-4 py-2.5 text-right text-2xs font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody x-data="{ deleteModal: false, deleteId: null, editModal: false, editData: {} }" class="divide-y divide-slate-50">
                    @forelse($absensi as $row)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-4 py-2.5 text-nowrap">
                            <div class="text-xs font-semibold text-slate-800">{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y') }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5 flex items-center gap-1">
                                <svg class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ \Carbon\Carbon::parse($row->created_at)->diffForHumans() }}
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-nowrap">
                            <div class="text-xs font-semibold text-slate-800">{{ $row->siswa->nama_siswa }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5">NIS: {{ $row->siswa->nis }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold bg-slate-50 text-slate-600 border border-slate-100">
                                {{ $row->kelas->nama_kelas }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <div class="w-7 h-7 rounded-md bg-slate-900 text-white flex items-center justify-center text-2xs font-bold mx-auto">
                                {{ $row->jam_ke }}
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            @php
                                $styles = match($row->status) {
                                    'hadir' => 'bg-emerald-50 text-emerald-600',
                                    'izin'  => 'bg-blue-50 text-blue-600',
                                    'sakit' => 'bg-amber-50 text-amber-600',
                                    'alpa'  => 'bg-rose-50 text-rose-600',
                                    default => 'bg-slate-50 text-slate-500'
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $styles }}">
                                {{ $row->status }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-md bg-slate-50 text-slate-500 flex items-center justify-center text-2xs font-bold uppercase border border-slate-100">
                                    {{ substr($row->creator->name, 0, 2) }}
                                </div>
                                <div class="text-2xs font-semibold text-slate-600 truncate max-w-[60px]">{{ $row->creator->name }}</div>
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button @click="editModal = true; editData = {id: {{ $row->id }}, status: '{{ $row->status }}', keterangan: '{{ $row->keterangan }}', nama: '{{ $row->siswa->nama_siswa }}'}" 
                                        class="p-1.5 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-md transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="deleteModal = true; deleteId = {{ $row->id }}" 
                                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-md transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center mb-2">
                                    <svg class="h-5 w-5 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <p class="text-xs font-semibold text-slate-700">Data Tidak Ditemukan</p>
                                <p class="text-2xs text-slate-400 mt-0.5">Belum ada catatan absensi yang sesuai filter.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse

                    <!-- Delete Modal -->
                    <template x-if="deleteModal">
                        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
                            <div @click.away="deleteModal = false" class="bg-white rounded-xl p-5 max-w-sm w-full shadow-2xl text-center">
                                <div class="w-10 h-10 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mb-1">Hapus Rekapan?</h3>
                                <p class="text-xs text-slate-400 mb-4">Data absensi siswa ini akan dihapus permanen.</p>
                                <div class="flex gap-2">
                                    <button @click="deleteModal = false" class="flex-1 py-2 bg-slate-100 text-slate-600 font-semibold rounded-lg text-xs">Batal</button>
                                    <form :action="'{{ url('absensi-siswa') }}/' + deleteId" method="POST" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-full py-2 bg-rose-600 text-white font-semibold rounded-lg text-xs">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Edit Modal -->
                    <template x-if="editModal">
                        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
                            <div @click.away="editModal = false" class="bg-white rounded-xl p-5 max-w-md w-full shadow-2xl">
                                <h3 class="text-sm font-bold text-slate-900 mb-1">Ubah Status Absensi</h3>
                                <p class="text-xs text-slate-400 mb-4">Siswa: <span class="text-slate-700 font-semibold" x-text="editData.nama"></span></p>
                                
                                <form :action="'{{ url('absensi-siswa') }}/' + editData.id" method="POST" class="space-y-3">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Status Kehadiran</label>
                                        <div class="grid grid-cols-2 gap-2">
                                            <template x-for="st in ['hadir', 'izin', 'sakit', 'alpa']">
                                                <label class="flex items-center gap-2 px-3 py-2 bg-slate-50 rounded-lg cursor-pointer hover:bg-indigo-50 transition-colors border border-slate-100">
                                                    <input type="radio" name="status" :value="st" :checked="editData.status == st" class="w-3.5 h-3.5 text-slate-900 border-slate-300">
                                                    <span class="text-xs font-semibold text-slate-600 uppercase" x-text="st"></span>
                                                </label>
                                            </template>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Keterangan</label>
                                        <textarea name="keterangan" x-model="editData.keterangan" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs font-medium focus:ring-1 focus:ring-slate-300"></textarea>
                                    </div>
                                    <div class="flex gap-2 pt-1">
                                        <button type="button" @click="editModal = false" class="flex-1 py-2 bg-slate-100 text-slate-600 font-semibold rounded-lg text-xs">Batal</button>
                                        <button type="submit" class="flex-1 bg-slate-900 text-white py-2 rounded-lg font-semibold text-xs">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    @if($absensi->hasPages())
    <div class="px-4 py-3 border-t border-slate-50">
        {{ $absensi->links() }}
    </div>
    @endif
</div>
@endsection
