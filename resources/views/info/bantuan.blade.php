@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <div class="flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="bg-white p-2 rounded-lg border border-slate-100 hover:bg-slate-50 transition-all">
            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Bantuan Sistem</h1>
            <p class="text-xs text-slate-500 mt-0.5">Panduan penggunaan aplikasi SMI SMAN 23 Bandung</p>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @php $sections = [
            ['id' => 'absensi', 'icon' => '👥', 'label' => 'Absensi Guru', 'color' => 'bg-emerald-50 text-emerald-700'],
            ['id' => 'siswa',   'icon' => '📋', 'label' => 'Absensi Siswa', 'color' => 'bg-blue-50 text-blue-700'],
            ['id' => 'laporan', 'icon' => '📊', 'label' => 'Laporan',       'color' => 'bg-indigo-50 text-indigo-700'],
            ['id' => 'akun',    'icon' => '🔐', 'label' => 'Akun & Password', 'color' => 'bg-amber-50 text-amber-700'],
        ]; @endphp
        @foreach($sections as $s)
        <a href="#{{ $s['id'] }}" class="flex flex-col items-center gap-1.5 p-4 bg-white rounded-xl border border-slate-100 hover:border-slate-200 hover:shadow-sm transition-all text-center">
            <span class="text-2xl">{{ $s['icon'] }}</span>
            <span class="text-2xs font-bold {{ $s['color'] }} px-2 py-0.5 rounded">{{ $s['label'] }}</span>
        </a>
        @endforeach
    </div>

    {{-- 1. Absensi Guru --}}
    <div id="absensi" class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="bg-emerald-600 px-5 py-3 flex items-center gap-3">
            <span class="text-lg">👥</span>
            <h2 class="text-sm font-bold text-white">Absensi Kehadiran Guru</h2>
        </div>
        <div class="p-5 space-y-4 text-xs text-slate-700 leading-relaxed">
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2"><span class="w-5 h-5 bg-emerald-100 text-emerald-700 rounded text-2xs font-black flex items-center justify-center">1</span> Cara Input Kehadiran</h3>
                <ol class="list-decimal list-inside space-y-1 ml-7 text-slate-600">
                    <li>Klik menu <strong>Absensi Guru</strong> di sidebar kiri.</li>
                    <li>Klik tombol <strong>Tambah Data</strong> (pojok kanan atas).</li>
                    <li>Isi tanggal, jam ke (0 untuk piket/jaga, 1–12 untuk jam pelajaran), kelas, guru, dan status kehadiran.</li>
                    <li>Klik <strong>Simpan</strong>.</li>
                </ol>
            </div>
            <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                <p class="font-bold text-slate-700 mb-1">📌 Keterangan Jam Ke:</p>
                <ul class="space-y-0.5 text-slate-600">
                    <li><strong>Jam 0</strong> = Piket jaga / sebelum KBM dimulai</li>
                    <li><strong>Jam 1–12</strong> = Jam pelajaran sesuai jadwal</li>
                </ul>
            </div>
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2"><span class="w-5 h-5 bg-emerald-100 text-emerald-700 rounded text-2xs font-black flex items-center justify-center">2</span> Edit & Hapus Data</h3>
                <ul class="list-disc list-inside ml-7 space-y-1 text-slate-600">
                    <li>Arahkan kursor ke baris data — akan muncul ikon ✏️ edit dan 🗑️ hapus.</li>
                    <li>Klik ikon ✏️ untuk membuka form edit.</li>
                    <li>Klik ikon 🗑️ lalu konfirmasi untuk menghapus.</li>
                </ul>
            </div>
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2"><span class="w-5 h-5 bg-emerald-100 text-emerald-700 rounded text-2xs font-black flex items-center justify-center">3</span> Status Kehadiran</h3>
                <div class="grid grid-cols-3 gap-2">
                    @foreach(['Hadir' => 'emerald', 'Mendampingi' => 'indigo', 'Tidak Hadir' => 'rose'] as $st => $c)
                    <span class="text-center px-2 py-1.5 bg-{{ $c }}-50 text-{{ $c }}-700 rounded-lg text-2xs font-bold">{{ $st }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Absensi Siswa --}}
    <div id="siswa" class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="bg-blue-600 px-5 py-3 flex items-center gap-3">
            <span class="text-lg">📋</span>
            <h2 class="text-sm font-bold text-white">Absensi Kehadiran Siswa</h2>
        </div>
        <div class="p-5 space-y-4 text-xs text-slate-700 leading-relaxed">
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2"><span class="w-5 h-5 bg-blue-100 text-blue-700 rounded text-2xs font-black flex items-center justify-center">1</span> Input Absensi Massal Siswa</h3>
                <ol class="list-decimal list-inside space-y-1 ml-7 text-slate-600">
                    <li>Masuk ke menu <strong>Absensi Siswa</strong>.</li>
                    <li>Pilih kelas yang akan diabsen.</li>
                    <li>Tentukan tanggal dan jam ke.</li>
                    <li>Centang status kehadiran tiap siswa (Hadir / Alpha / Izin / Sakit).</li>
                    <li>Klik <strong>Simpan Semua</strong>.</li>
                </ol>
            </div>
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                <p class="font-bold text-blue-700 mb-1">💡 Tips:</p>
                <p class="text-blue-600">Gunakan filter kelas di halaman index untuk melihat rekap absensi per kelas atau per tanggal.</p>
            </div>
        </div>
    </div>

    {{-- 3. Laporan --}}
    <div id="laporan" class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="bg-indigo-600 px-5 py-3 flex items-center gap-3">
            <span class="text-lg">📊</span>
            <h2 class="text-sm font-bold text-white">Laporan & Rekap</h2>
        </div>
        <div class="p-5 space-y-4 text-xs text-slate-700 leading-relaxed">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <h3 class="font-bold text-slate-800">Laporan Rekap Siswa</h3>
                    <p class="text-slate-600">Rekap kehadiran seluruh siswa per rentang tanggal, bisa difilter per kelas atau per siswa. Tersedia export data.</p>
                </div>
                <div class="space-y-1.5">
                    <h3 class="font-bold text-slate-800">Rekap Kinerja Guru</h3>
                    <p class="text-slate-600">Penilaian performa guru berdasarkan kehadiran mengajar. Hanya bisa diakses Admin dan Manajemen Guru.</p>
                </div>
            </div>
            <div class="bg-amber-50 border border-amber-100 rounded-lg p-3 flex items-start gap-2">
                <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-amber-700 font-medium">Fitur laporan dan rekap kinerja hanya dapat diakses oleh role <strong>Admin</strong> dan <strong>Manajemen Guru</strong>.</p>
            </div>
        </div>
    </div>

    {{-- 4. Akun & Password --}}
    <div id="akun" class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="bg-amber-500 px-5 py-3 flex items-center gap-3">
            <span class="text-lg">🔐</span>
            <h2 class="text-sm font-bold text-white">Akun & Manajemen Password</h2>
        </div>
        <div class="p-5 space-y-4 text-xs text-slate-700 leading-relaxed">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2 p-3 bg-slate-50 rounded-lg border border-slate-100">
                    <h3 class="font-bold text-slate-900">Ubah Password Sendiri</h3>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Klik foto profil/nama di sudut kanan atas.</li>
                        <li>Pilih <strong>Ubah Password</strong>.</li>
                        <li>Isi password lama dan password baru (min. 8 karakter).</li>
                        <li>Klik Simpan.</li>
                    </ol>
                </div>
                <div class="space-y-2 p-3 bg-indigo-50 rounded-lg border border-indigo-100">
                    <h3 class="font-bold text-indigo-900">Reset Password (Admin)</h3>
                    <ol class="list-decimal list-inside space-y-1 text-indigo-700">
                        <li>Masuk ke <strong>Pengaturan → Manajemen User</strong>.</li>
                        <li>Klik ikon 🔑 di samping user yang ingin direset.</li>
                        <li>Isi password baru dan konfirmasi.</li>
                        <li>Aktivitas tercatat di Audit Log.</li>
                    </ol>
                </div>
            </div>
            <div class="bg-rose-50 border border-rose-100 rounded-lg p-3 flex items-start gap-2">
                <svg class="w-4 h-4 text-rose-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="font-bold text-rose-700">Lupa Password?</p>
                    <p class="text-rose-600 mt-0.5">Sistem ini tidak menggunakan email reset otomatis. Hubungi Administrator Sistem sekolah secara langsung untuk mendapatkan password baru.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Role Akses --}}
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="bg-slate-900 px-5 py-3 flex items-center gap-3">
            <span class="text-lg">🛡️</span>
            <h2 class="text-sm font-bold text-white">Hak Akses Per Role</h2>
        </div>
        <div class="p-5 overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-2.5 font-bold text-slate-500 uppercase tracking-wider text-2xs">Fitur</th>
                        <th class="pb-2.5 text-center font-bold text-indigo-600 uppercase tracking-wider text-2xs">Admin</th>
                        <th class="pb-2.5 text-center font-bold text-emerald-600 uppercase tracking-wider text-2xs">Manajemen</th>
                        <th class="pb-2.5 text-center font-bold text-amber-600 uppercase tracking-wider text-2xs">Sekretaris</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @php
                    $akses = [
                        ['Absensi Guru (lihat)', '✅', '✅', '✅ (kelas sendiri)'],
                        ['Absensi Guru (input)', '✅', '✅', '✅'],
                        ['Absensi Siswa', '✅', '✅', '✅'],
                        ['Rekap Kinerja Guru', '✅', '✅', '❌'],
                        ['Laporan Rekap', '✅', '✅', '❌'],
                        ['Audit Log', '✅', '❌', '❌'],
                        ['Manajemen User', '✅', '❌', '❌'],
                        ['Reset Password User', '✅', '❌', '❌'],
                        ['Pengaturan Guru/Kelas', '✅', '❌', '❌'],
                    ];
                    @endphp
                    @foreach($akses as $row)
                    <tr>
                        <td class="py-2 font-semibold text-slate-700">{{ $row[0] }}</td>
                        <td class="py-2 text-center">{{ $row[1] }}</td>
                        <td class="py-2 text-center">{{ $row[2] }}</td>
                        <td class="py-2 text-center text-slate-500 text-2xs">{{ $row[3] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-center text-2xs text-slate-400 font-semibold pb-2">
        Butuh bantuan lebih lanjut? Hubungi Administrator Sistem SMAN 23 Bandung.
    </p>
</div>
@endsection
