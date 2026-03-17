@extends('layouts.app')

@section('content')
<div x-data="{ showTambah: false, editId: null, hapusId: null, editData: {} }" class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('admin.settings') }}" class="hover:text-slate-600">Pengaturan</a><span>/</span>
                <span class="text-slate-600 font-semibold">Kelas</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">Manajemen Kelas</h1>
        </div>
        <button @click="showTambah = true" class="flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-black transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Kelas
        </button>
    </div>

    <!-- Pencarian -->
    <div class="bg-white rounded-xl border border-slate-100 p-3">
        <form method="GET" class="flex items-center gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama kelas..." class="flex-1 text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300">
            <button type="submit" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-200">Cari</button>
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100">
                    <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider w-16">#</th>
                    <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Nama Kelas</th>
                    <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Jumlah Siswa</th>
                    <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($kelas as $i => $k)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-4 py-2.5 text-xs text-slate-400">{{ $kelas->firstItem() + $i }}</td>
                    <td class="px-4 py-2.5 text-xs font-semibold text-slate-800">{{ $k->nama_kelas }}</td>
                    <td class="px-4 py-2.5 text-xs text-slate-500">{{ $k->siswa_count }} siswa</td>
                    <td class="px-4 py-2.5 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button @click="editId = {{ $k->id }}; editData = { nama_kelas: '{{ $k->nama_kelas }}' }" class="p-1.5 rounded-md hover:bg-slate-100 text-slate-400 hover:text-slate-700 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button @click="hapusId = {{ $k->id }}" class="p-1.5 rounded-md hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada data kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($kelas->hasPages())<div class="px-4 py-3 border-t border-slate-100">{{ $kelas->links() }}</div>@endif
    </div>

    <!-- Modal Tambah -->
    <div x-show="showTambah" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="showTambah = false" class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Kelas Baru</h3>
            <form method="POST" action="{{ route('settings.kelas.store') }}">@csrf
                <label class="block text-2xs font-semibold text-slate-500 mb-1">Nama Kelas *</label>
                <input name="nama_kelas" required placeholder="Contoh: X IPA 1" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300 mb-4">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="showTambah = false" class="px-4 py-2 text-xs font-semibold text-slate-500">Batal</button>
                    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-semibold hover:bg-black">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div x-show="editId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="editId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Edit Kelas</h3>
            <form method="POST" :action="'{{ url('settings/kelas') }}/' + editId">@csrf @method('PUT')
                <label class="block text-2xs font-semibold text-slate-500 mb-1">Nama Kelas *</label>
                <input name="nama_kelas" x-model="editData.nama_kelas" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300 mb-4">
                <div class="flex justify-end gap-2">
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
            <h3 class="text-sm font-bold text-slate-900 mb-1">Hapus Kelas?</h3>
            <p class="text-xs text-slate-400 mb-4">Kelas dengan siswa terdaftar tidak bisa dihapus.</p>
            <form method="POST" :action="'{{ url('settings/kelas') }}/' + hapusId">@csrf @method('DELETE')
                <div class="flex gap-2">
                    <button type="button" @click="hapusId = null" class="flex-1 py-2 text-xs font-semibold bg-slate-100 rounded-lg hover:bg-slate-200">Batal</button>
                    <button type="submit" class="flex-1 py-2 text-xs font-semibold text-white bg-rose-600 rounded-lg hover:bg-rose-700">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
