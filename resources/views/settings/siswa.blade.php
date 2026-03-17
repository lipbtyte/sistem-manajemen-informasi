@extends('layouts.app')

@section('content')
<div x-data="{ 
    showTambah: false, 
    editId: null, 
    hapusId: null, 
    editData: {} 
}" class="space-y-4">
    
    {{-- ═══ HEADER ═══ --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                <a href="{{ route('admin.settings') }}" class="hover:text-slate-600">Pengaturan</a>
                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-900">Database Siswa</span>
            </div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Manajemen Murid <span class="text-indigo-600">v2.3</span></h1>
            <p class="text-xs text-slate-500 mt-0.5 font-medium italic">Data lengkap murid SMAN 23 Bandung termasuk Wali Kelas & JK.</p>
        </div>
        <button @click="showTambah = true" class="flex items-center gap-2 bg-slate-900 text-white px-5 py-2.5 rounded-xl text-xs font-black shadow-lg shadow-slate-200 hover:bg-black transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
            Tambah Siswa
        </button>
    </div>

    {{-- ═══ FILTER ═══ --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Pencarian Cepat</label>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari NIS, Nama, atau Wali Kelas..." 
                       class="w-full bg-slate-50 border-none rounded-xl text-xs font-bold py-2.5 focus:ring-2 focus:ring-slate-900 transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Filter Kelas</label>
                <select name="kelas_id" class="w-full bg-slate-50 border-none rounded-xl text-xs font-bold py-2.5 focus:ring-2 focus:ring-slate-900 transition-all cursor-pointer">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Status</label>
                <select name="status" class="w-full bg-slate-50 border-none rounded-xl text-xs font-bold py-2.5 focus:ring-2 focus:ring-slate-900 transition-all cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ request('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-black py-2.5 rounded-xl text-xs transition-all">Filter</button>
                <a href="{{ route('settings.siswa') }}" class="p-2.5 bg-slate-50 text-slate-400 hover:text-rose-500 rounded-xl transition-all" title="Reset"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg></a>
            </div>
        </form>
    </div>

    {{-- ═══ TABLE ═══ --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-5 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">NIS & Gender</th>
                        <th class="px-5 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Identitas Siswa</th>
                        <th class="px-5 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kelas & Wali</th>
                        <th class="px-5 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-5 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($siswa as $s)
                    <tr class="hover:bg-slate-50/30 transition-colors group">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-black font-mono text-slate-400 group-hover:text-slate-900 transition-colors tracking-tighter">{{ $s->nis }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black {{ $s->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-100' : 'bg-rose-50 text-rose-600 ring-1 ring-rose-100' }}">
                                    {{ $s->jenis_kelamin }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="text-[12px] text-slate-400 font-bold text-slate-800">{{ $s->nama_siswa }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="text-xs font-bold text-slate-800">{{ $s->kelas->nama_kelas ?? '—' }}</div>
                            <div class="text-[9px] text-slate-400 font-bold uppercase tracking-wide mt-0.5">Wali: {{ $s->wali_kelas ?? 'Belum Diatur' }}</div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            @php
                                $statusStyle = $s->status == 'aktif' 
                                    ? 'bg-emerald-50 text-emerald-600 ring-emerald-100' 
                                    : 'bg-slate-100 text-slate-400 ring-slate-200';
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase ring-1 {{ $statusStyle }}">
                                {{ $s->status == 'aktif' ? 'Aktif' : 'Off' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button @click="editId = {{ $s->id }}; editData = { 
                                    id: {{ $s->id }},
                                    nis: '{{ $s->nis }}', 
                                    nama_siswa: '{{ addslashes($s->nama_siswa) }}', 
                                    jk: '{{ $s->jenis_kelamin }}',
                                    kelas_id: {{ $s->kelas_id }}, 
                                    wali_kelas: '{{ addslashes($s->wali_kelas) }}',
                                    status: '{{ $s->status }}' 
                                }" class="p-2 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-all">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="hapusId = {{ $s->id }}" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-slate-300 italic text-xs">Data murid tidak ditemukan dalam database.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($siswa->hasPages())
        <div class="px-5 py-4 border-t border-slate-50 bg-slate-50/10">
            {{ $siswa->links() }}
        </div>
        @endif
    </div>

    {{-- ═══ MODAL TAMBAH ═══ --}}
    <div x-show="showTambah" x-transition class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display:none">
        <div @click.away="showTambah = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate__animated animate__fadeInUp">
            <div class="bg-slate-900 px-6 py-5 text-white flex justify-between items-center">
                 <div>
                    <h3 class="text-lg font-black tracking-tight">Tambah Siswa Baru</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Entri Database Murid v2.3</p>
                 </div>
                 <button @click="showTambah = false" class="p-2 hover:bg-white/10 rounded-xl transition-all"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            
            <form method="POST" action="{{ route('settings.siswa.store') }}" class="p-6">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">NIS *</label>
                        <input name="nis" required placeholder="Contoh: 2026001" 
                               class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-slate-900 transition-all">
                    </div>
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Jenis Kelamin *</label>
                        <div class="flex gap-2">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="L" class="hidden peer" checked>
                                <div class="text-center py-2.5 rounded-xl text-[11px] font-black uppercase ring-1 ring-slate-200 peer-checked:bg-blue-50 peer-checked:text-blue-600 peer-checked:ring-blue-600 transition-all">Lelaki</div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="P" class="hidden peer">
                                <div class="text-center py-2.5 rounded-xl text-[11px] font-black uppercase ring-1 ring-slate-200 peer-checked:bg-rose-50 peer-checked:text-rose-600 peer-checked:ring-rose-600 transition-all">Perempuan</div>
                            </label>
                        </div>
                    </div>
                    <div class="col-span-2 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Nama Lengkap Murid *</label>
                        <input name="nama_siswa" required placeholder="Masukkan nama sesuai ijazah..." 
                               class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-slate-900 transition-all">
                    </div>
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Pilih Kelas *</label>
                        <select name="kelas_id" required class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-slate-900 transition-all cursor-pointer">
                            <option value="">Pilih...</option>
                            @foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Status Akun *</label>
                        <select name="status" required class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-slate-900 transition-all cursor-pointer">
                            <option value="aktif">Aktif</option>
                            <option value="tidak_aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-span-2 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Wali Kelas (Opsional)</label>
                        <input name="wali_kelas" placeholder="Nama guru wali kelas..." 
                               class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-slate-900 transition-all">
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" @click="showTambah = false" class="flex-1 py-3 text-xs font-black text-slate-400 hover:text-slate-600 transition-all">Batal</button>
                    <button type="submit" class="flex-[3] bg-slate-900 hover:bg-black text-white font-black py-3 rounded-2xl text-xs shadow-lg shadow-slate-200 transition-all active:scale-95">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══ MODAL EDIT ═══ --}}
    <div x-show="editId !== null" x-transition class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display:none">
        <div @click.away="editId = null" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="bg-indigo-600 px-6 py-5 text-white flex justify-between items-center">
                 <div>
                    <h3 class="text-lg font-black tracking-tight" x-text="'Edit: ' + editData.nama_siswa"></h3>
                    <p class="text-[10px] text-indigo-100 font-bold uppercase tracking-widest mt-0.5">Perbarui Data Murid</p>
                 </div>
                 <button @click="editId = null" class="p-2 hover:bg-white/10 rounded-xl transition-all"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            
            <form method="POST" :action="'{{ url('settings/siswa') }}/' + editId" class="p-6">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">NIS *</label>
                        <input name="nis" x-model="editData.nis" required 
                               class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-indigo-600 transition-all">
                    </div>
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" x-model="editData.jk" required class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-indigo-600 transition-all cursor-pointer">
                            <option value="L">Lelaki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-span-2 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Nama Lengkap Murid *</label>
                        <input name="nama_siswa" x-model="editData.nama_siswa" required
                               class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-indigo-600 transition-all">
                    </div>
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Pilih Kelas *</label>
                        <select name="kelas_id" x-model="editData.kelas_id" required class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-indigo-600 transition-all cursor-pointer">
                            @foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Status Akun *</label>
                        <select name="status" x-model="editData.status" required class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-indigo-600 transition-all cursor-pointer">
                            <option value="aktif">Aktif</option>
                            <option value="tidak_aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-span-2 space-y-1.5">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Wali Kelas</label>
                        <input name="wali_kelas" x-model="editData.wali_kelas"
                               class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-black text-slate-900 focus:ring-2 focus:ring-indigo-600 transition-all">
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" @click="editId = null" class="flex-1 py-3 text-xs font-black text-slate-400 hover:text-slate-600 transition-all">Batal</button>
                    <button type="submit" class="flex-[3] bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 rounded-2xl text-xs shadow-lg shadow-indigo-100 transition-all active:scale-95">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══ MODAL HAPUS ═══ --}}
    <div x-show="hapusId !== null" x-transition class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="hapusId = null" class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center">
            <div class="w-16 h-16 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce"><svg class="w-8 h-8 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></div>
            <h3 class="text-lg font-black text-slate-900 mb-1 leading-tight">Eliminasi Data Murid?</h3>
            <p class="text-xs text-slate-400 mb-6 font-medium">Tindakan ini permanen. Seluruh history kehadiran siswa ini akan ikut terhapus dari sistem.</p>
            <form method="POST" :action="'{{ url('settings/siswa') }}/' + hapusId">@csrf @method('DELETE')
                <div class="flex gap-3">
                    <button type="button" @click="hapusId = null" class="flex-1 py-3 text-xs font-black bg-slate-50 text-slate-400 rounded-2xl hover:bg-slate-100 transition-all">Tunda</button>
                    <button type="submit" class="flex-1 py-3 text-xs font-black text-white bg-rose-600 rounded-2xl hover:bg-rose-700 shadow-lg shadow-rose-100 transition-all active:scale-95">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
