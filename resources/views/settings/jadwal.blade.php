@extends('layouts.app')

@section('content')
<div x-data="{ showTambah: false, editId: null, hapusId: null, editData: {} }" class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('admin.settings') }}" class="hover:text-slate-600">Pengaturan</a><span>/</span>
                <span class="text-slate-600 font-semibold">Jadwal KBM</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">Jadwal Kegiatan Belajar Mengajar</h1>
        </div>
        <button @click="showTambah = true" class="flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-black transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Jadwal
        </button>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl border border-slate-100 p-3">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select name="guru_id" class="text-xs border border-slate-200 rounded-lg px-3 py-2 min-w-[160px]">
                <option value="">Semua Guru</option>
                @foreach($guru as $g)
                    <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_guru }}</option>
                @endforeach
            </select>
            <select name="kelas_id" class="text-xs border border-slate-200 rounded-lg px-3 py-2">
                <option value="">Semua Kelas</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="hari" class="text-xs border border-slate-200 rounded-lg px-3 py-2">
                <option value="">Semua Hari</option>
                @foreach(\App\Models\JadwalMengajar::HARI_LABELS as $num => $label)
                    <option value="{{ $num }}" {{ request('hari') == $num ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-200">Filter</button>
            @if(request()->hasAny(['guru_id','kelas_id','hari']))
                <a href="{{ route('settings.jadwal') }}" class="text-xs text-slate-400 hover:text-slate-600">Reset</a>
            @endif
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Hari</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Jam Ke</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Guru</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Kelas</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Total Jam</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($jadwal as $j)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-4 py-2.5 text-xs font-semibold text-slate-700">{{ $j->nama_hari }}</td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $j->jam_ke }}</td>
                        <td class="px-4 py-2.5 text-xs font-semibold text-slate-800">{{ $j->guru->nama_guru ?? '—' }}</td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $j->kelas->nama_kelas ?? '—' }}</td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $j->total_jam_mengajar }} jam</td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button @click="editId = {{ $j->id }}; editData = { guru_id: '{{ $j->guru_id }}', kelas_id: '{{ $j->kelas_id }}', hari: '{{ $j->hari }}', jam_ke: '{{ $j->jam_ke }}', total_jam_mengajar: '{{ $j->total_jam_mengajar }}' }" class="p-1.5 rounded-md hover:bg-slate-100 text-slate-400 hover:text-slate-700 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="hapusId = {{ $j->id }}" class="p-1.5 rounded-md hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada jadwal mengajar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($jadwal->hasPages())<div class="px-4 py-3 border-t border-slate-100">{{ $jadwal->links() }}</div>@endif
    </div>

    @php $formFields = ''; @endphp

    <!-- Modal Tambah -->
    <div x-show="showTambah" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="showTambah = false" class="bg-white rounded-xl shadow-2xl w-full max-w-md p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Jadwal Mengajar</h3>
            <form method="POST" action="{{ route('settings.jadwal.store') }}">@csrf
                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2"><label class="block text-2xs font-semibold text-slate-500 mb-1">Guru *</label>
                        <select name="guru_id" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            <option value="">Pilih Guru</option>
                            @foreach($guru as $g)<option value="{{ $g->id }}">{{ $g->nama_guru }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Kelas *</label>
                        <select name="kelas_id" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            <option value="">Pilih</option>
                            @foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Hari *</label>
                        <select name="hari" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            @foreach(\App\Models\JadwalMengajar::HARI_LABELS as $num => $label)<option value="{{ $num }}">{{ $label }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Jam Ke *</label><input type="number" name="jam_ke" min="1" max="15" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Total Jam *</label><input type="number" name="total_jam_mengajar" min="1" max="8" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2"></div>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="showTambah = false" class="px-4 py-2 text-xs font-semibold text-slate-500">Batal</button>
                    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-semibold hover:bg-black">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div x-show="editId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="editId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-md p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Edit Jadwal</h3>
            <form method="POST" :action="'{{ url('settings/jadwal') }}/' + editId">@csrf @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2"><label class="block text-2xs font-semibold text-slate-500 mb-1">Guru *</label>
                        <select name="guru_id" x-model="editData.guru_id" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            @foreach($guru as $g)<option value="{{ $g->id }}">{{ $g->nama_guru }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Kelas *</label>
                        <select name="kelas_id" x-model="editData.kelas_id" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            @foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Hari *</label>
                        <select name="hari" x-model="editData.hari" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            @foreach(\App\Models\JadwalMengajar::HARI_LABELS as $num => $label)<option value="{{ $num }}">{{ $label }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Jam Ke *</label><input type="number" name="jam_ke" x-model="editData.jam_ke" min="1" max="15" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Total Jam *</label><input type="number" name="total_jam_mengajar" x-model="editData.total_jam_mengajar" min="1" max="8" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2"></div>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="editId = null" class="px-4 py-2 text-xs font-semibold text-slate-500">Batal</button>
                    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-semibold hover:bg-black">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div x-show="hapusId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="hapusId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-5 text-center">
            <div class="w-10 h-10 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-3"><svg class="w-5 h-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></div>
            <h3 class="text-sm font-bold text-slate-900 mb-1">Hapus Jadwal?</h3>
            <p class="text-xs text-slate-400 mb-4">Data jadwal akan dihapus permanen.</p>
            <form method="POST" :action="'{{ url('settings/jadwal') }}/' + hapusId">@csrf @method('DELETE')
                <div class="flex gap-2">
                    <button type="button" @click="hapusId = null" class="flex-1 py-2 text-xs font-semibold bg-slate-100 rounded-lg hover:bg-slate-200">Batal</button>
                    <button type="submit" class="flex-1 py-2 text-xs font-semibold text-white bg-rose-600 rounded-lg hover:bg-rose-700">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
