<?php

namespace App\Http\Controllers\Piket;

use App\Http\Controllers\Controller;
use App\Http\Requests\Piket\StoreKehadiranRequest;
use App\Services\Piket\KehadiranService;
use App\Models\Kehadiran;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    protected $kehadiranService;

    public function __construct(KehadiranService $kehadiranService)
    {
        $this->kehadiranService = $kehadiranService;
    }

    /**
     * Menampilkan daftar kehadiran guru dengan filter.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Kehadiran::with(['guru', 'kelas'])->orderByDesc('tanggal')->orderByDesc('jam_ke');

        // 🔐 Security: Sekretaris hanya boleh lihat data kelasnya
        if ($user->role === 'sekretaris_kelas') {
            $query->where('kelas_id', $user->kelas_id);
        }

        // Filter Tanggal (Rentang atau Tunggal)
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai]);
        } elseif ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter Guru
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        // Filter Kelas (Pilih kelas untuk Admin/Manajemen)
        if ($user->role !== 'sekretaris_kelas' && $request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $kehadiran = $query->paginate(15)->withQueryString();
        $gurus = Guru::aktif()->orderBy('nama_guru')->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('kehadiran.index', compact('kehadiran', 'gurus', 'kelas'));
    }

    /**
     * Menampilkan form input kehadiran.
     */
    public function create(Request $request)
    {
        $user = auth()->user();
        $gurus = Guru::aktif()->orderBy('nama_guru')->get();
        
        // 🔐 Security: Batasi pilihan kelas jika Sekretaris
        if ($user->role === 'sekretaris_kelas') {
            $kelas = Kelas::where('id', $user->kelas_id)->get();
        } else {
            $kelas = Kelas::orderBy('nama_kelas')->get();
        }

        $kehadiran = null;
        if ($request->filled('edit')) {
            $kehadiran = Kehadiran::findOrFail($request->edit);
            
            // 🛡️ Otorisasi: Pastikan sekretaris tidak mengedit kelas lain
            if ($user->role === 'sekretaris_kelas' && $kehadiran->kelas_id !== $user->kelas_id) {
                abort(403, 'Anda tidak diizinkan mengubah data kelas lain.');
            }
        }
        
        return view('kehadiran.create', compact('gurus', 'kelas', 'kehadiran'));
    }

    /**
     * Menyimpan data kehadiran via Service.
     */
    public function store(StoreKehadiranRequest $request)
    {
        $this->kehadiranService->store($request->validated());

        return redirect()->route('kehadiran.index')->with('success', 'Data kehadiran berhasil disimpan.');
    }

    /**
     * Memperbarui data kehadiran via Service.
     */
    public function update(StoreKehadiranRequest $request, Kehadiran $kehadiran)
    {
        $this->kehadiranService->update($kehadiran, $request->validated());

        return redirect()->route('kehadiran.index')->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    /**
     * Menghapus data kehadiran via Service.
     */
    public function destroy(Kehadiran $kehadiran)
    {
        $this->kehadiranService->destroy($kehadiran);

        return back()->with('success', 'Data kehadiran berhasil dihapus.');
    }
}
