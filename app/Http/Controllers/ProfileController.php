<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\AuditLog;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman Ubah Password milik user yang sedang login.
     */
    public function showChangePassword()
    {
        return view('profile.change_password');
    }

    /**
     * Proses Ubah Password oleh user sendiri.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'password_lama'    => 'required',
            'password_baru'    => 'required|min:8|confirmed',
        ], [
            'password_lama.required'         => 'Password lama wajib diisi.',
            'password_baru.required'          => 'Password baru wajib diisi.',
            'password_baru.min'               => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed'         => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama yang Anda masukkan salah.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->password_baru)]);

        AuditLog::record(
            $user->id,
            'CHANGE_PASSWORD',
            'User mengubah password sendiri.',
            'Auth'
        );

        return back()->with('success', 'Password berhasil diubah. Silakan login ulang jika diperlukan.');
    }

    /**
     * (Admin Only) Reset password user oleh admin.
     */
    public function resetPassword(Request $request, User $user)
    {
        // Hanya admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'password_baru' => 'required|min:8|confirmed',
        ], [
            'password_baru.required'  => 'Password baru wajib diisi.',
            'password_baru.min'       => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->update(['password' => Hash::make($request->password_baru)]);

        AuditLog::record(
            Auth::id(),
            'RESET_PASSWORD',
            "Admin mereset password user: {$user->name} (ID: {$user->id}, Email: {$user->email})",
            'Auth',
            User::class,
            $user->id
        );

        return back()->with('success', "Password untuk akun {$user->name} berhasil direset.");
    }
}
