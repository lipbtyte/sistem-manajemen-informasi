@extends('layouts.app')

@section('content')
<div x-data="{ showTambah: false, editId: null, hapusId: null, resetId: null, resetNama: '', editData: {} }" class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('admin.settings') }}" class="hover:text-slate-600">Pengaturan</a><span>/</span>
                <span class="text-slate-600 font-semibold">Users</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">Manajemen User &amp; Hak Akses</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun, role, dan password pengguna sistem.</p>
        </div>
        <button @click="showTambah = true" class="flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-black transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah User
        </button>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl border border-slate-100 p-3">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau email..." class="flex-1 min-w-[180px] text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300">
            <select name="role" class="text-xs border border-slate-200 rounded-lg px-3 py-2">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="manajemen_guru" {{ request('role') == 'manajemen_guru' ? 'selected' : '' }}>Manajemen Guru</option>
                <option value="sekretaris_kelas" {{ request('role') == 'sekretaris_kelas' ? 'selected' : '' }}>Sekretaris Kelas</option>
                <option value="guru_penilai" {{ request('role') == 'guru_penilai' ? 'selected' : '' }}>Guru Penilai</option>
            </select>
            <button type="submit" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-200">Filter</button>
            <a href="{{ route('settings.users') }}" class="text-xs text-slate-400 hover:text-slate-600 font-semibold px-2 py-2">Reset</a>
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Role</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Kelas</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $u)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center text-[9px] font-bold text-white flex-shrink-0">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <span class="text-xs font-semibold text-slate-800">{{ $u->name }}</span>
                                @if($u->id === auth()->id())
                                    <span class="px-1.5 py-0.5 rounded text-2xs font-bold bg-emerald-50 text-emerald-600">Anda</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $u->email }}</td>
                        <td class="px-4 py-2.5">
                            @php
                                $badge = match($u->role) {
                                    'admin' => 'bg-indigo-50 text-indigo-600',
                                    'manajemen_guru' => 'bg-emerald-50 text-emerald-600',
                                    'sekretaris_kelas' => 'bg-amber-50 text-amber-600',
                                    'guru_penilai' => 'bg-cyan-50 text-cyan-600',
                                    default => 'bg-slate-50 text-slate-500',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $badge }}">{{ str_replace('_', ' ', ucfirst($u->role)) }}</span>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-slate-500">{{ $u->kelas->nama_kelas ?? '—' }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <!-- Edit -->
                                <button @click="editId = {{ $u->id }}; editData = { name: '{{ addslashes($u->name) }}', email: '{{ $u->email }}', role: '{{ $u->role }}', kelas_id: '{{ $u->kelas_id ?? '' }}' }" 
                                        title="Edit User"
                                        class="p-1.5 rounded-md hover:bg-slate-100 text-slate-400 hover:text-slate-700 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <!-- Reset Password (admin only) -->
                                <button @click="resetId = {{ $u->id }}; resetNama = '{{ addslashes($u->name) }}'"
                                        title="Reset Password"
                                        class="p-1.5 rounded-md hover:bg-indigo-50 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </button>
                                @if($u->id !== auth()->id())
                                <!-- Hapus -->
                                <button @click="hapusId = {{ $u->id }}" 
                                        title="Hapus User"
                                        class="p-1.5 rounded-md hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada data user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())<div class="px-4 py-3 border-t border-slate-100">{{ $users->links() }}</div>@endif
    </div>

    <!-- ═══ Modal Tambah ═══ -->
    <div x-show="showTambah" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="showTambah = false" class="bg-white rounded-xl shadow-2xl w-full max-w-md">
            <div class="bg-slate-900 px-5 py-4 rounded-t-xl">
                <h3 class="text-sm font-bold text-white">Tambah User Baru</h3>
                <p class="text-2xs text-slate-400 mt-0.5">Isi data akun pengguna baru sistem.</p>
            </div>
            <form method="POST" action="{{ route('settings.users.store') }}" class="p-5">@csrf
                <div class="space-y-3">
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Nama Lengkap *</label><input name="name" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Email *</label><input type="email" name="email" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Password * <span class="text-slate-300">(min. 6 karakter)</span></label><input type="password" name="password" required minlength="6" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-slate-300"></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Role *</label>
                            <select name="role" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                                <option value="admin">Admin</option>
                                <option value="manajemen_guru">Manajemen Guru</option>
                                <option value="sekretaris_kelas">Sekretaris Kelas</option>
                                <option value="guru_penilai">Guru Penilai</option>
                            </select>
                        </div>
                        <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Kelas (opsional)</label>
                            <select name="kelas_id" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                                <option value="">— Tidak ada —</option>
                                @foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="showTambah = false" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700">Batal</button>
                    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-semibold hover:bg-black active:scale-95 transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══ Modal Edit ═══ -->
    <div x-show="editId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="editId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-md">
            <div class="bg-slate-900 px-5 py-4 rounded-t-xl">
                <h3 class="text-sm font-bold text-white">Edit Data User</h3>
            </div>
            <form method="POST" :action="'{{ url('settings/users') }}/' + editId" class="p-5">@csrf @method('PUT')
                <div class="space-y-3">
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Nama *</label><input name="name" x-model="editData.name" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Email *</label><input type="email" name="email" x-model="editData.email" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2"></div>
                    <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Password Baru <span class="text-slate-300">(kosongkan jika tidak diubah)</span></label><input type="password" name="password" minlength="6" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2"></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Role *</label>
                            <select name="role" x-model="editData.role" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                                <option value="admin">Admin</option>
                                <option value="manajemen_guru">Manajemen Guru</option>
                                <option value="sekretaris_kelas">Sekretaris Kelas</option>
                                <option value="guru_penilai">Guru Penilai</option>
                            </select>
                        </div>
                        <div><label class="block text-2xs font-semibold text-slate-500 mb-1">Kelas</label>
                            <select name="kelas_id" x-model="editData.kelas_id" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2">
                                <option value="">— Tidak ada —</option>
                                @foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="editId = null" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700">Batal</button>
                    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded-lg text-xs font-semibold hover:bg-black active:scale-95 transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══ Modal Reset Password (Admin Only) ═══ -->
    <div x-show="resetId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="resetId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-sm">
            <div class="bg-indigo-600 px-5 py-4 rounded-t-xl">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Reset Password User</h3>
                        <p class="text-2xs text-indigo-200 mt-0.5">Aktivitas ini akan dicatat di audit log</p>
                    </div>
                </div>
            </div>
            <form method="POST" :action="'{{ url('profil/reset-password') }}/' + resetId" class="p-5">
                @csrf @method('PUT')
                <p class="text-xs text-slate-600 mb-4">Atur password baru untuk akun: <strong x-text="resetNama" class="text-slate-900"></strong></p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-2xs font-semibold text-slate-500 mb-1">Password Baru * <span class="text-slate-300">(min. 8 karakter)</span></label>
                        <input type="password" name="password_baru" id="adminPwBaru" required minlength="8" 
                               class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-300">
                    </div>
                    <div>
                        <label class="block text-2xs font-semibold text-slate-500 mb-1">Konfirmasi Password *</label>
                        <input type="password" name="password_baru_confirmation" required minlength="8"
                               class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-300">
                    </div>
                </div>
                <div class="bg-amber-50 border border-amber-100 rounded-lg p-2.5 mt-3 flex items-start gap-2">
                    <svg class="w-3.5 h-3.5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-2xs font-medium text-amber-700">Informasikan password baru ini langsung kepada pengguna secara aman.</p>
                </div>
                <div class="flex gap-2 mt-4">
                    <button type="button" @click="resetId = null" class="flex-1 py-2 text-xs font-semibold bg-slate-100 rounded-lg hover:bg-slate-200">Batal</button>
                    <button type="submit" class="flex-[2] py-2 text-xs font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 active:scale-95 transition-all">Reset Password</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══ Modal Hapus ═══ -->
    <div x-show="hapusId !== null" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display:none">
        <div @click.away="hapusId = null" class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-5 text-center">
            <div class="w-10 h-10 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-3"><svg class="w-5 h-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></div>
            <h3 class="text-sm font-bold text-slate-900 mb-1">Hapus Akun User?</h3>
            <p class="text-xs text-slate-400 mb-4">Akun ini tidak akan bisa login lagi. Tindakan tidak dapat dibatalkan.</p>
            <form method="POST" :action="'{{ url('settings/users') }}/' + hapusId">@csrf @method('DELETE')
                <div class="flex gap-2">
                    <button type="button" @click="hapusId = null" class="flex-1 py-2 text-xs font-semibold bg-slate-100 rounded-lg hover:bg-slate-200">Batal</button>
                    <button type="submit" class="flex-1 py-2 text-xs font-semibold text-white bg-rose-600 rounded-lg hover:bg-rose-700">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
