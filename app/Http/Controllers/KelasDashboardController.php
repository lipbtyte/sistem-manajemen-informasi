<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Kelas;
use App\Models\Kehadiran;
use App\Models\Guru;
use Illuminate\Support\Facades\Auth;

class KelasDashboardController extends Controller
{
    public function index(Request $request, $nama_kelas)
    {
        $kelas = Kelas::where('nama_kelas', $nama_kelas)->firstOrFail();
        $user = Auth::user();

        // Access Control: Sekretaris only for their class
        if ($user->role === 'sekretaris_kelas' && $user->kelas_id !== $kelas->id) {
            abort(403, 'Anda tidak memiliki akses ke dashboard kelas ini.');
        }

        $query = Kehadiran::with(['guru', 'creator'])->where('kelas_id', $kelas->id);

        // Filters
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }
        if ($request->filled('status')) {
            $query->where('status_kehadiran', $request->status);
        }

        $history = $query->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc')->paginate(10);

        // Stats
        $stats = [
            'Hadir' => Kehadiran::where('kelas_id', $kelas->id)->where('status_kehadiran', 'Hadir')->count(),
            'Tidak Hadir' => Kehadiran::where('kelas_id', $kelas->id)->where('status_kehadiran', 'Tidak Hadir')->count(),
            'Mendampingi' => Kehadiran::where('kelas_id', $kelas->id)->where('status_kehadiran', 'Mendampingi')->count(),
        ];

        $gurus = Guru::all();

        return view('kelas.dashboard', compact('kelas', 'history', 'stats', 'gurus'));
    }
}
