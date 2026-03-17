<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\User;

class AuditLogController extends Controller
{
    /**
     * Menampilkan daftar log aktivitas dengan fitur filter.
     */
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        // Filter berdasarkan User
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan Modul
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter berdasarkan Aktivitas/Aksi
        if ($request->filled('aktivitas')) {
            $query->where('aktivitas', 'LIKE', '%' . $request->aktivitas . '%');
        }

        $logs = $query->paginate(50)->withQueryString();
        
        // Data untuk dropdown filter
        $users = User::orderBy('name')->get();
        $modules = AuditLog::select('module')->whereNotNull('module')->distinct()->pluck('module');

        return view('admin.audit_logs', compact('logs', 'users', 'modules'));
    }
}
