<?php

namespace App\Http\Controllers\Performance;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\PenilaianKinerjaGuru;
use App\Services\Performance\PerformanceService;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    protected $performanceService;

    public function __construct(PerformanceService $performanceService)
    {
        $this->performanceService = $performanceService;
    }

    /**
     * Menampilkan daftar kinerja guru per periode.
     */
    public function index(Request $request)
    {
        $periode = $request->periode ?? now()->format('Y-\W' . str_pad(now()->weekOfYear, 2, '0', STR_PAD_LEFT));
        
        // Ambil semua guru aktif dengan penilaian mereka di periode tersebut
        $gurus = Guru::aktif()
            ->with(['penilaianKinerja' => function($query) use ($periode) {
                $query->where('periode', $periode);
            }])
            ->get();

        return view('performance.index', compact('gurus', 'periode'));
    }

    /**
     * Sinkronisasi data absensi ke skor kinerja (Update Skor Objektif).
     */
    public function sync(Request $request)
    {
        $request->validate(['periode' => 'required']);
        
        $gurus = Guru::aktif()->pluck('id');
        foreach ($gurus as $id) {
            $this->performanceService->syncSkorObjektif($id, $request->periode);
        }

        return back()->with('success', 'Skor objektif (absensi) berhasil disinkronkan.');
    }

    /**
     * Update skor observasi manual.
     */
    public function updateScore(Request $request)
    {
        $validated = $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'periode' => 'required',
            'skor_observasi' => 'required|numeric|min:0|max:100',
            'catatan_observasi' => 'nullable|string'
        ]);

        $this->performanceService->updateObservasi(
            $validated['guru_id'],
            $validated['periode'],
            $validated['skor_observasi'],
            $validated['catatan_observasi']
        );

        return back()->with('success', 'Skor observasi berhasil diperbarui.');
    }
}
