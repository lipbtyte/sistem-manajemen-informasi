<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogActivityMiddleware
{
    /**
     * Otomatis mencatat aktivitas "View" atau "Generate Report".
     */
    public function handle(Request $request, Closure $next, $module = 'System')
    {
        $response = $next($request);

        if (Auth::check() && $request->isMethod('get')) {
            $routeName = $request->route() ? $request->route()->getName() : $request->path();
            
            // Hanya catat aksi yang relevan (Laporan, Detail, Dashboard)
            if (str_contains($routeName, 'index') || str_contains($routeName, 'laporan') || str_contains($routeName, 'dashboard')) {
                AuditLog::record(
                    Auth::id(),
                    'VIEW_PAGE',
                    'Mengkases halaman: ' . $routeName,
                    $module
                );
            }
        }

        return $response;
    }
}
