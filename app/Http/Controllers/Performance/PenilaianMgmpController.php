<?php

namespace App\Http\Controllers\Performance;

use App\Http\Controllers\Controller;
use App\Models\Mgmp;
use App\Models\PenilaianMgmp;
use App\Services\Performance\PenilaianMgmpService;
use Illuminate\Http\Request;

class PenilaianMgmpController extends Controller
{
    protected PenilaianMgmpService $service;

    public function __construct(PenilaianMgmpService $service)
    {
        $this->service = $service;
    }

    /**
     * Halaman utama Penilaian MGMP.
     */
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $filters = [
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'mgmp_id' => $request->mgmp_id,
        ];

        $penilaian = $this->service->getPenilaianFiltered($filters);
        $mgmpList = Mgmp::withCount('guru')->orderBy('nama_mapel')->get();

        // Statistik ringkas
        $statsQuery = PenilaianMgmp::where('bulan', $bulan)->where('tahun', $tahun);
        $stats = [
            'total'      => $statsQuery->count(),
            'rata_rata'  => round($statsQuery->avg('skor_akhir') ?? 0, 1),
            'tertinggi'  => round($statsQuery->max('skor_akhir') ?? 0, 1),
            'terendah'   => round($statsQuery->min('skor_akhir') ?? 0, 1),
        ];

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return view('penilaian-mgmp.index', compact(
            'penilaian', 'mgmpList', 'bulan', 'tahun', 'stats', 'bulanList'
        ));
    }

    /**
     * Sinkronisasi skor kehadiran otomatis untuk semua MGMP.
     */
    public function sync(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2024',
        ]);

        $count = $this->service->syncSemuaMgmp($request->bulan, $request->tahun);

        return back()->with('success', "Skor kehadiran {$count} kelompok MGMP berhasil disinkronkan.");
    }

    /**
     * Simpan atau update penilaian MGMP (siswa & administrasi).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mgmp_id'           => 'required|exists:mgmp,id',
            'bulan'             => 'required|integer|between:1,12',
            'tahun'             => 'required|integer|min:2024',
            'skor_siswa'        => 'required|numeric|min:0|max:100',
            'skor_administrasi' => 'required|numeric|min:0|max:100',
            'catatan'           => 'nullable|string|max:1000',
        ]);

        // Ambil skor kehadiran otomatis
        $existing = PenilaianMgmp::where('mgmp_id', $validated['mgmp_id'])
            ->where('bulan', $validated['bulan'])
            ->where('tahun', $validated['tahun'])
            ->first();

        $validated['skor_kehadiran'] = $existing?->skor_kehadiran ?? 0;

        $this->service->simpanPenilaian($validated);

        return back()->with('success', 'Penilaian MGMP berhasil disimpan.');
    }

    /**
     * Hapus penilaian MGMP.
     */
    public function destroy(PenilaianMgmp $penilaianMgmp)
    {
        $penilaianMgmp->delete();
        return back()->with('success', 'Data penilaian MGMP berhasil dihapus.');
    }

    /**
     * Export ke CSV.
     */
    public function export(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $data = PenilaianMgmp::with(['mgmp', 'mgmp.guru'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('mgmp_id')
            ->get();

        $bulanNama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $filename = "penilaian_mgmp_{$bulanNama[$bulan]}_{$tahun}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            
            fputcsv($file, [
                'No', 'MGMP / Mata Pelajaran', 'Jumlah Anggota',
                'Skor Kehadiran', 'Skor Siswa', 'Skor Administrasi',
                'Skor Akhir', 'Predikat', 'Catatan'
            ]);

            foreach ($data as $i => $item) {
                fputcsv($file, [
                    $i + 1,
                    $item->mgmp->nama_mapel ?? '-',
                    $item->mgmp->guru->count() ?? 0,
                    $item->skor_kehadiran,
                    $item->skor_siswa,
                    $item->skor_administrasi,
                    $item->skor_akhir,
                    $item->predikat,
                    $item->catatan ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
