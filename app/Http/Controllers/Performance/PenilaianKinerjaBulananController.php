<?php

namespace App\Http\Controllers\Performance;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\PenilaianKinerjaBulanan;
use App\Services\Performance\PenilaianKinerjaBulananService;
use Illuminate\Http\Request;

class PenilaianKinerjaBulananController extends Controller
{
    protected PenilaianKinerjaBulananService $service;

    public function __construct(PenilaianKinerjaBulananService $service)
    {
        $this->service = $service;
    }

    /**
     * Halaman utama Penilaian Kinerja Guru Bulanan.
     */
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $filters = [
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'guru_id' => $request->guru_id,
        ];

        $penilaian = $this->service->getPenilaianFiltered($filters);
        $gurus = Guru::aktif()->orderBy('nama_guru')->get();
        $windowAktif = $this->service->isWindowAktif();

        // Statistik ringkas
        $statsQuery = PenilaianKinerjaBulanan::where('bulan', $bulan)->where('tahun', $tahun);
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

        return view('penilaian-kinerja.index', compact(
            'penilaian', 'gurus', 'bulan', 'tahun', 'windowAktif', 'stats', 'bulanList'
        ));
    }

    /**
     * Sinkronisasi skor kehadiran otomatis untuk semua guru.
     */
    public function sync(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2024',
        ]);

        $count = $this->service->syncSemuaGuru($request->bulan, $request->tahun);

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return back()->with('success', "Skor kehadiran {$count} guru untuk {$bulanList[$request->bulan]} {$request->tahun} berhasil disinkronkan.");
    }

    /**
     * Simpan atau update penilaian manual (administrasi & manajemen).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'guru_id'              => 'required|exists:guru,id',
            'bulan'                => 'required|integer|between:1,12',
            'tahun'                => 'required|integer|min:2024',
            'skor_administrasi_avg'=> 'required|numeric|min:0|max:100',
            'skor_manajemen_avg'   => 'nullable|numeric|min:0|max:100',
            'catatan'              => 'nullable|string|max:1000',
        ]);

        // v2.3: Jika belum pernah sync kehadiran, lakukan sync sekarang
        if (!$existing) {
            $this->service->syncSkorKehadiran($validated['guru_id'], $validated['bulan'], $validated['tahun']);
            $existing = PenilaianKinerjaBulanan::where('guru_id', $validated['guru_id'])
                ->where('bulan', $validated['bulan'])
                ->where('tahun', $validated['tahun'])
                ->first();
        }

        $validated['skor_kehadiran'] = $existing?->skor_kehadiran ?? 0;

        $this->service->simpanPenilaian($validated);

        return back()->with('success', 'Penilaian kinerja guru berhasil disimpan.');
    }

    /**
     * Hapus penilaian.
     */
    public function destroy(PenilaianKinerjaBulanan $penilaianKinerja)
    {
        $penilaianKinerja->delete();
        return back()->with('success', 'Data penilaian kinerja berhasil dihapus.');
    }

    /**
     * Export ke CSV.
     */
    public function export(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $data = PenilaianKinerjaBulanan::with('guru')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('guru_id')
            ->get();

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $filename = "penilaian_kinerja_{$bulanList[$bulan]}_{$tahun}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            
            fputcsv($file, [
                'No', 'Nama Guru', 'Mata Pelajaran',
                'Skor Kehadiran', 'Skor Administrasi', 'Skor Manajemen',
                'Skor Akhir', 'Predikat', 'Catatan'
            ]);

            foreach ($data as $i => $item) {
                fputcsv($file, [
                    $i + 1,
                    $item->guru->nama_guru ?? '-',
                    $item->guru->mata_pelajaran ?? '-',
                    $item->skor_kehadiran,
                    $item->skor_administrasi_avg,
                    $item->skor_manajemen_avg ?? '-',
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
