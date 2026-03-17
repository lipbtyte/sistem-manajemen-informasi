@extends('layouts.app')

@section('content')
<div x-data="{ showTambah: false, editId: null, hapusId: null, editData: {} }" class="space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('admin.settings') }}" class="hover:text-slate-600">Pengaturan</a>
                <span>/</span>
                <span class="text-slate-600 font-semibold">Guru</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">Manajemen Guru</h1>
        </div>
        <button @click="showTambah = true" class="flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-black transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Guru
        </button>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-white rounded-xl border border-slate-100 p-3">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, kode, atau mapel..." class="flex-1 min-w-[200px] text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300 focus:border-slate-300">
            <select name="status" class="text-xs border border-slate-200 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="non-aktif" {{ request('status') == 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
            <button type="submit" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-200 transition-colors">Filter</button>
            @if(request()->hasAny(['cari','status']))
                <a href="{{ route('settings.guru') }}" class="text-xs text-slate-400 hover:text-slate-600">Reset</a>
            @endif
        </form>
    </div>

    <!-- Tabel Data Guru -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Kode</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">NIP</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Nama Guru</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Jabatan</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($guru as $g)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-4 py-2.5 text-xs font-mono font-bold text-slate-500">{{ $g->kode_guru }}</td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $g->nip ?? '—' }}</td>
                        <td class="px-4 py-2.5 text-xs font-semibold text-slate-800">{{ $g->nama_guru }}</td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $g->mata_pelajaran ?? '—' }}</td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $g->jabatan ?? '—' }}</td>
                        <td class="px-4 py-2.5">
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $g->status == 'aktif' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                {{ ucfirst($g->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button @click="editId = {{ $g->id }}; editData = {{ json_encode($g->toArray()) }}" class="p-1.5 rounded-md hover:bg-slate-100 text-slate-400 hover:text-slate-700 transition-colors" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="hapusId = {{ $g->id }}" class="p-1.5 rounded-md hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-colors" title="Hapus">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada data guru.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($guru->hasPages())
        <div class="px-4 py-3 border-t border-slate-100">{{ $guru->links() }}</div>
        @endif
    </div>

    <!-- Modal Tambah Guru -->
    <div x-show="showTambah" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="showTambah = false" class="bg-white rounded-xl shadow-2xl w-full max-w-lg p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Data Guru</h3>
            <form method="POST" action="{{ route('settings.guru.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Kode Guru *</label><input name="kode_guru" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">NIP</label><input name="nip" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div class="col-span-2"><label class="block text-2xs font-semibold text-slate-500 mb-1">Nama Guru *</label><input name="nama_guru" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Mata Pelajaran</label><input name="mata_pelajaran" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Jabatan</label><input name="jabatan" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Status *</label>
                        <select name="status" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            <option value="aktif">Aktif</option>
                            <option value="non-aktif">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="showTambah = false" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700">Batal</button>
                    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-semibold hover:bg-black">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Guru -->
    <div x-show="editId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="editId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-lg p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Edit Data Guru</h3>
            <form method="POST" :action="'{{ url('settings/guru') }}/' + editId">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Kode Guru *</label><input name="kode_guru" x-model="editData.kode_guru" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">NIP</label><input name="nip" x-model="editData.nip" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div class="col-span-2"><label class="block text-2xs font-semibold text-slate-500 mb-1">Nama Guru *</label><input name="nama_guru" x-model="editData.nama_guru" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Mata Pelajaran</label><input name="mata_pelajaran" x-model="editData.mata_pelajaran" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Jabatan</label><input name="jabatan" x-model="editData.jabatan" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Status *</label>
                        <select name="status" x-model="editData.status" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                            <option value="aktif">Aktif</option>
                            <option value="non-aktif">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="editId = null" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700">Batal</button>
                    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-semibold hover:bg-black">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div x-show="hapusId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="hapusId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-5 text-center">
            <div class="w-10 h-10 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mb-1">Hapus Data Guru?</h3>
            <p class="text-xs text-slate-400 mb-4">Data yang dihapus tidak dapat dikembalikan.</p>
            <form method="POST" :action="'{{ url('settings/guru') }}/' + hapusId">
                @csrf @method('DELETE')
                <div class="flex gap-2">
                    <button type="button" @click="hapusId = null" class="flex-1 py-2 text-xs font-semibold text-slate-500 bg-slate-100 rounded-lg hover:bg-slate-200">Batal</button>
                    <button type="submit" class="flex-1 py-2 text-xs font-semibold text-white bg-rose-600 rounded-lg hover:bg-rose-700">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
