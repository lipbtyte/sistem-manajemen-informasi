<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\KehadiranSiswa;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Services\Siswa\KehadiranSiswaService;
use Illuminate\Http\Request;

class KehadiranSiswaController extends Controller
{
    protected $kehadiranSiswaService;

    public function __construct(KehadiranSiswaService $kehadiranSiswaService)
    {
        $this->kehadiranSiswaService = $kehadiranSiswaService;
    }

    /**
     * Dashboard Utama Kehadiran Siswa (Large Table View & Filters)
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = KehadiranSiswa::with(['siswa', 'kelas', 'creator']);

        // Filter Role: Sekretaris hanya bisa lihat kelasnya
        if ($user->role === 'sekretaris_kelas') {
            $query->where('kelas_id', $user->kelas_id);
        }

        // --- Filtering Logic ---
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensi = $query->orderBy('tanggal', 'desc')->paginate(50)->withQueryString();
        
        $kelas = Kelas::all();
        $siswas = $user->role === 'sekretaris_kelas' 
            ? Siswa::where('kelas_id', $user->kelas_id)->get() 
            : Siswa::all();

        return view('siswa.index', compact('absensi', 'kelas', 'siswas'));
    }

    /**
     * Form Input Absensi Masal (Per Hari/Jam)
     */
    public function create(Request $request)
    {
        $user = auth()->user();
        $kelasId = $user->role === 'sekretaris_kelas' ? $user->kelas_id : $request->kelas_id;
        $tanggal = $request->tanggal ?? date('Y-m-d');

        if (!$kelasId) {
            return redirect()->route('siswa.absensi.index')->with('error', 'Pilih kelas terlebih dahulu.');
        }

        $kelas = Kelas::with('siswa')->find($kelasId);
        $siswas = $kelas->siswa()->aktif()->orderBy('nama_siswa')->get();

        return view('siswa.create', compact('kelas', 'siswas', 'tanggal'));
    }

    /**
     * Simpan Absensi Masal
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'  => 'required|date',
            'kelas_id' => 'required|exists:kelas,id',
            'jam_ke'   => 'required|integer|min:1|max:15',
            'absensi'  => 'required|array',
            'absensi.*' => 'required|in:hadir,izin,sakit,alpa',
            'keterangan.*' => 'nullable|string|max:255'
        ]);

        foreach ($validated['absensi'] as $siswaId => $status) {
            $this->kehadiranSiswaService->store([
                'tanggal'    => $validated['tanggal'],
                'kelas_id'   => $validated['kelas_id'],
                'siswa_id'   => $siswaId,
                'jam_ke'     => $validated['jam_ke'],
                'status'     => $status,
                'keterangan' => $request->keterangan[$siswaId] ?? null,
            ]);
        }

        return redirect()->route('siswa.absensi.index')->with('success', 'Berhasil mencatat absensi siswa.');
    }

    /**
     * Update/Edit Absensi Satuan (Modal)
     */
    public function update(Request $request, KehadiranSiswa $kehadiranSiswa)
    {
        $validated = $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpa',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $kehadiranSiswa->update($validated);

        return back()->with('success', 'Data absensi berhasil diperbarui.');
    }

    /**
     * Menghapus data absensi siswa.
     */
    public function destroy(KehadiranSiswa $kehadiranSiswa)
    {
        $this->kehadiranSiswaService->destroy($kehadiranSiswa);

        return back()->with('success', 'Data absensi berhasil dihapus.');
    }
}
