<?php

namespace App\Http\Controllers\Rekap;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\RekapKehadiranGuru;
use App\Services\Rekap\RekapKehadiranService;
use Illuminate\Http\Request;

class RekapKehadiranController extends Controller
{
    protected RekapKehadiranService $rekapService;

    public function __construct(RekapKehadiranService $rekapService)
    {
        $this->rekapService = $rekapService;
    }

    /**
     * Halaman utama Rekap Kehadiran Guru (Per Pekan).
     */
    public function index(Request $request)
    {
        $tahun = $request->tahun ?? now()->year;
        $mingguKe = $request->minggu_ke ?? $this->rekapService->hitungMingguKe(now());

        // v2.3: Tambah filter tanggal mulai & akhir
        $filters = [
            'minggu_ke'        => $request->minggu_ke,
            'tahun'            => $tahun,
            'guru_id'          => $request->guru_id,
            'mata_pelajaran'   => $request->mata_pelajaran,
            'kelas_id'         => $request->kelas_id,
            'tanggal_mulai'    => $request->tanggal_mulai,    // v2.3
            'tanggal_selesai'  => $request->tanggal_selesai,  // v2.3
        ];

        $rekap = $this->rekapService->getRekapFiltered($filters);
        $daftarMinggu = $this->rekapService->getDaftarMinggu($tahun);
        $gurus = Guru::aktif()->orderBy('nama_guru')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaranList = Guru::aktif()
            ->whereNotNull('mata_pelajaran')
            ->distinct()
            ->pluck('mata_pelajaran')
            ->sort()
            ->values();

        // Statistik ringkas
        $stats = [
            'total_guru'    => $rekap->total(),
            'rata_rata'     => $rekap->count() > 0 ? round($rekap->avg('persentase_kehadiran'), 1) : 0,
            'tertinggi'     => $rekap->count() > 0 ? $rekap->max('persentase_kehadiran') : 0,
            'terendah'      => $rekap->count() > 0 ? $rekap->min('persentase_kehadiran') : 0,
        ];

        return view('rekap-kehadiran.index', compact(
            'rekap', 'daftarMinggu', 'gurus', 'kelasList',
            'mataPelajaranList', 'mingguKe', 'tahun', 'stats'
        ));
    }

    /**
     * Sinkronisasi rekap kehadiran untuk pekan tertentu.
     */
    public function sync(Request $request)
    {
        $request->validate([
            'minggu_ke' => 'required|integer|min:1',
            'tahun'     => 'required|integer|min:2024',
        ]);

        $count = $this->rekapService->syncSemuaGuru(
            $request->minggu_ke,
            $request->tahun
        );

        return back()->with('success', "Rekap kehadiran {$count} guru untuk Pekan {$request->minggu_ke} berhasil disinkronkan.");
    }

    /**
     * Edit satu rekap kehadiran (manual override).
     */
    public function update(Request $request, RekapKehadiranGuru $rekapKehadiran)
    {
        $validated = $request->validate([
            'total_jam_wajib' => 'required|integer|min:0',
            'total_jam_hadir' => 'required|integer|min:0',
        ]);

        $persentase = $validated['total_jam_wajib'] > 0
            ? min(100, round(($validated['total_jam_hadir'] / $validated['total_jam_wajib']) * 100, 2))
            : 0;

        $rekapKehadiran->update([
            'total_jam_wajib'      => $validated['total_jam_wajib'],
            'total_jam_hadir'      => $validated['total_jam_hadir'],
            'persentase_kehadiran' => $persentase,
        ]);

        return back()->with('success', 'Data rekap berhasil diperbarui.');
    }

    /**
     * Hapus satu rekap kehadiran.
     */
    public function destroy(RekapKehadiranGuru $rekapKehadiran)
    {
        $rekapKehadiran->delete();
        return back()->with('success', 'Data rekap berhasil dihapus.');
    }

    /**
     * Export data rekap ke Excel (CSV).
     */
    public function export(Request $request)
    {
        $tahun = $request->tahun ?? now()->year;
        
        $query = RekapKehadiranGuru::with('guru')
            ->where('tahun', $tahun)
            ->orderBy('minggu_ke')
            ->orderBy('guru_id');

        if ($request->filled('minggu_ke')) {
            $query->where('minggu_ke', $request->minggu_ke);
        }

        $data = $query->get();

        $filename = "rekap_kehadiran_guru_{$tahun}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            
            fputcsv($file, [
                'No', 'Nama Guru', 'Mata Pelajaran', 'Pekan Ke', 
                'Tanggal Mulai', 'Tanggal Selesai',
                'Jam Wajib', 'Jam Hadir', 'Persentase (%)', 'Kategori'
            ]);

            foreach ($data as $i => $item) {
                fputcsv($file, [
                    $i + 1,
                    $item->guru->nama_guru ?? '-',
                    $item->guru->mata_pelajaran ?? '-',
                    $item->minggu_ke,
                    $item->tanggal_mulai->format('d/m/Y'),
                    $item->tanggal_selesai->format('d/m/Y'),
                    $item->total_jam_wajib,
                    $item->total_jam_hadir,
                    $item->persentase_kehadiran,
                    $item->kategori,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
