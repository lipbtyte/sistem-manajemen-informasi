<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mgmp;
use App\Models\Siswa;
use App\Models\User;
use App\Models\JadwalMengajar;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    // ══════════════════════════════════════════════
    // HALAMAN UTAMA PENGATURAN
    // ══════════════════════════════════════════════

    public function index()
    {
        $stats = [
            'guru'   => Guru::count(),
            'kelas'  => Kelas::count(),
            'siswa'  => Siswa::count(),
            'users'  => User::count(),
            'jadwal' => JadwalMengajar::count(),
            'mgmp'   => Mgmp::count(), // v2.3
        ];

        return view('settings.index', compact('stats'));
    }

    // ══════════════════════════════════════════════
    // MANAJEMEN GURU — CRUD + AUTO-SYNC MGMP (v2.3)
    // ══════════════════════════════════════════════

    public function guruIndex(Request $request)
    {
        $query = Guru::with('mgmp'); // v2.3: eager load MGMP

        // Pencarian berdasarkan nama, kode, atau mata pelajaran
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('nama_guru', 'like', "%{$cari}%")
                  ->orWhere('kode_guru', 'like', "%{$cari}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$cari}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // v2.3: Filter MGMP
        if ($request->filled('mgmp_id')) {
            $query->where('mgmp_id', $request->mgmp_id);
        }

        $guru = $query->orderBy('nama_guru')->paginate(20)->withQueryString();
        $mgmpList = Mgmp::orderBy('nama_mapel')->get(); // v2.3

        return view('settings.guru', compact('guru', 'mgmpList'));
    }

    public function guruStore(Request $request)
    {
        $validated = $request->validate([
            'kode_guru'       => 'required|string|max:20|unique:guru,kode_guru',
            'nip'             => 'nullable|string|max:30',
            'nama_guru'       => 'required|string|max:100',
            'mata_pelajaran'  => 'nullable|string|max:60',
            'jabatan'         => 'nullable|string|max:50',
            'status'          => 'required|in:aktif,non-aktif',
        ]);

        // v2.3: Auto-sync MGMP berdasarkan mata pelajaran
        if (!empty($validated['mata_pelajaran'])) {
            $validated['mgmp_id'] = Mgmp::autoSync($validated['mata_pelajaran']);
        }

        Guru::create($validated);
        AuditLog::record(Auth::id(), 'CREATE_GURU', "Menambah guru: {$validated['nama_guru']}", 'Settings');

        return back()->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function guruUpdate(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'kode_guru'       => "required|string|max:20|unique:guru,kode_guru,{$guru->id}",
            'nip'             => 'nullable|string|max:30',
            'nama_guru'       => 'required|string|max:100',
            'mata_pelajaran'  => 'nullable|string|max:60',
            'jabatan'         => 'nullable|string|max:50',
            'status'          => 'required|in:aktif,non-aktif',
        ]);

        // v2.3: Auto-sync MGMP jika mata pelajaran berubah
        if (!empty($validated['mata_pelajaran'])) {
            $validated['mgmp_id'] = Mgmp::autoSync($validated['mata_pelajaran']);
        } else {
            $validated['mgmp_id'] = null;
        }

        $guru->update($validated);
        AuditLog::record(Auth::id(), 'UPDATE_GURU', "Mengubah data guru: {$guru->nama_guru}", 'Settings');

        return back()->with('success', 'Data guru berhasil diperbarui.');
    }

    public function guruDestroy(Guru $guru)
    {
        $nama = $guru->nama_guru;
        $guru->delete();
        AuditLog::record(Auth::id(), 'DELETE_GURU', "Menghapus guru: {$nama}", 'Settings');

        return back()->with('success', 'Data guru berhasil dihapus.');
    }

    // ══════════════════════════════════════════════
    // MANAJEMEN KELAS — CRUD
    // ══════════════════════════════════════════════

    public function kelasIndex(Request $request)
    {
        $query = Kelas::withCount('siswa');

        if ($request->filled('cari')) {
            $query->where('nama_kelas', 'like', "%{$request->cari}%");
        }

        $kelas = $query->orderBy('nama_kelas')->paginate(20)->withQueryString();

        return view('settings.kelas', compact('kelas'));
    }

    public function kelasStore(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:30|unique:kelas,nama_kelas',
        ]);

        Kelas::create($validated);
        AuditLog::record(Auth::id(), 'CREATE_KELAS', "Menambah kelas: {$validated['nama_kelas']}", 'Settings');

        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function kelasUpdate(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama_kelas' => "required|string|max:30|unique:kelas,nama_kelas,{$kelas->id}",
        ]);

        $kelas->update($validated);
        AuditLog::record(Auth::id(), 'UPDATE_KELAS', "Mengubah kelas: {$kelas->nama_kelas}", 'Settings');

        return back()->with('success', 'Kelas berhasil diperbarui.');
    }

    public function kelasDestroy(Kelas $kelas)
    {
        if ($kelas->siswa()->count() > 0) {
            return back()->with('error', 'Kelas tidak bisa dihapus karena masih memiliki siswa terdaftar.');
        }

        $nama = $kelas->nama_kelas;
        $kelas->delete();
        AuditLog::record(Auth::id(), 'DELETE_KELAS', "Menghapus kelas: {$nama}", 'Settings');

        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    // ══════════════════════════════════════════════
    // MANAJEMEN SISWA (MURID) — CRUD (v2.3: + jk, wali_kelas)
    // ══════════════════════════════════════════════

    public function siswaIndex(Request $request)
    {
        $query = Siswa::with('kelas');

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('nama_siswa', 'like', "%{$cari}%")
                  ->orWhere('nis', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // v2.3: Filter jenis kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $siswa = $query->orderBy('nama_siswa')->paginate(25)->withQueryString();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('settings.siswa', compact('siswa', 'kelas'));
    }

    public function siswaStore(Request $request)
    {
        $validated = $request->validate([
            'nis'            => 'required|string|max:20|unique:siswa,nis',
            'nama_siswa'     => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',         // v2.3
            'kelas_id'       => 'required|exists:kelas,id',
            'wali_kelas'     => 'nullable|string|max:100',  // v2.3
            'status'         => 'required|in:aktif,tidak_aktif',
        ]);

        Siswa::create($validated);
        AuditLog::record(Auth::id(), 'CREATE_SISWA', "Menambah siswa: {$validated['nama_siswa']}", 'Settings');

        return back()->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function siswaUpdate(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis'            => "required|string|max:20|unique:siswa,nis,{$siswa->id}",
            'nama_siswa'     => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',         // v2.3
            'kelas_id'       => 'required|exists:kelas,id',
            'wali_kelas'     => 'nullable|string|max:100',  // v2.3
            'status'         => 'required|in:aktif,tidak_aktif',
        ]);

        $siswa->update($validated);
        AuditLog::record(Auth::id(), 'UPDATE_SISWA', "Mengubah siswa: {$siswa->nama_siswa}", 'Settings');

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function siswaDestroy(Siswa $siswa)
    {
        $nama = $siswa->nama_siswa;
        $siswa->delete();
        AuditLog::record(Auth::id(), 'DELETE_SISWA', "Menghapus siswa: {$nama}", 'Settings');

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    // ══════════════════════════════════════════════
    // JADWAL KBM — CRUD
    // ══════════════════════════════════════════════

    public function jadwalIndex(Request $request)
    {
        $query = JadwalMengajar::with(['guru', 'kelas']);

        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        $jadwal = $query->orderBy('hari')->orderBy('jam_ke')->paginate(25)->withQueryString();
        $guru   = Guru::aktif()->orderBy('nama_guru')->get();
        $kelas  = Kelas::orderBy('nama_kelas')->get();

        return view('settings.jadwal', compact('jadwal', 'guru', 'kelas'));
    }

    public function jadwalStore(Request $request)
    {
        $validated = $request->validate([
            'guru_id'            => 'required|exists:guru,id',
            'kelas_id'           => 'required|exists:kelas,id',
            'hari'               => 'required|integer|min:1|max:6',
            'jam_ke'             => 'required|integer|min:1|max:15',
            'total_jam_mengajar' => 'required|integer|min:1|max:8',
        ]);

        JadwalMengajar::create($validated);
        AuditLog::record(Auth::id(), 'CREATE_JADWAL', 'Menambah jadwal mengajar baru', 'Settings');

        return back()->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function jadwalUpdate(Request $request, JadwalMengajar $jadwal)
    {
        $validated = $request->validate([
            'guru_id'            => 'required|exists:guru,id',
            'kelas_id'           => 'required|exists:kelas,id',
            'hari'               => 'required|integer|min:1|max:6',
            'jam_ke'             => 'required|integer|min:1|max:15',
            'total_jam_mengajar' => 'required|integer|min:1|max:8',
        ]);

        $jadwal->update($validated);
        AuditLog::record(Auth::id(), 'UPDATE_JADWAL', 'Mengubah jadwal mengajar', 'Settings');

        return back()->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function jadwalDestroy(JadwalMengajar $jadwal)
    {
        $jadwal->delete();
        AuditLog::record(Auth::id(), 'DELETE_JADWAL', 'Menghapus jadwal mengajar', 'Settings');

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }

    // ══════════════════════════════════════════════
    // MANAJEMEN USER — CRUD (v2.3: + guru_penilai)
    // ══════════════════════════════════════════════

    public function usersIndex(Request $request)
    {
        $query = User::with('kelas');

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('email', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('name')->paginate(20)->withQueryString();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('settings.users', compact('users', 'kelas'));
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,manajemen_guru,sekretaris_kelas,guru_penilai', // v2.3
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);
        AuditLog::record(Auth::id(), 'CREATE_USER', "Menambah user: {$validated['name']}", 'Settings');

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function usersUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => "required|email|unique:users,email,{$user->id}",
            'password' => 'nullable|min:6',
            'role'     => 'required|in:admin,manajemen_guru,sekretaris_kelas,guru_penilai', // v2.3
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);
        AuditLog::record(Auth::id(), 'UPDATE_USER', "Mengubah user: {$user->name}", 'Settings');

        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function usersDestroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $nama = $user->name;
        $user->delete();
        AuditLog::record(Auth::id(), 'DELETE_USER', "Menghapus user: {$nama}", 'Settings');

        return back()->with('success', 'User berhasil dihapus.');
    }
}
