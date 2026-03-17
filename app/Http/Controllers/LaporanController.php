<?php

namespace App\Http\Controllers;

use App\Models\KehadiranSiswa;
use App\Models\Kelas;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = KehadiranSiswa::with(['siswa', 'kelas', 'creator']);

        // Filter Kelas (Prioritas untuk Sekretaris)
        if (auth()->user()->role === 'sekretaris_kelas') {
            $query->where('kelas_id', auth()->user()->kelas_id);
        } elseif ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter Siswa (Opsional)
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter Rentang Tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }

        // Export Excel action
        if ($request->filled('action') && $request->action === 'export') {
            return $this->exportExcel($query);
        }

        $absensiSiswa = $query->latest('tanggal')->paginate(50)->withQueryString();
        
        // Data untuk Filter
        $kelas = Kelas::orderBy('nama_kelas')->get();
        
        // Audit Log
        AuditLog::record(Auth::id(), 'VIEW_REPORT_SISWA', 'Melihat laporan rekap absensi siswa', 'Laporan');

        return view('laporan.index', compact('absensiSiswa', 'kelas'));
    }

    /**
     * Export data absensi siswa ke CSV/Excel
     */
    private function exportExcel($query)
    {
        $data = $query->latest('tanggal')->get();

        $filename = 'rekap_absensi_siswa_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            // BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Header Row
            fputcsv($file, ['No', 'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jam Ke', 'Status', 'Keterangan', 'Petugas Input', 'Waktu Input']);

            foreach ($data as $idx => $row) {
                fputcsv($file, [
                    $idx + 1,
                    \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y'),
                    $row->siswa->nis ?? '-',
                    $row->siswa->nama_siswa ?? '-',
                    $row->kelas->nama_kelas ?? '-',
                    $row->jam_ke,
                    ucfirst($row->status),
                    $row->keterangan ?? '-',
                    $row->creator->name ?? 'System',
                    $row->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        AuditLog::record(Auth::id(), 'EXPORT_REPORT_SISWA', 'Mengekspor laporan absensi siswa ke Excel', 'Laporan');

        return response()->stream($callback, 200, $headers);
    }
}
