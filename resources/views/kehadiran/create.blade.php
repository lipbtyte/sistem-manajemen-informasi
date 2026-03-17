@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4 text-center">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">{{ isset($kehadiran) ? 'Ubah' : 'Input' }} Kehadiran Guru</h1>
        <p class="text-xs text-slate-500 mt-1">Pastikan data yang dimasukkan sudah sesuai dengan jurnal kelas.</p>
    </div>

    {{-- Tampilkan error validasi --}}
    @if($errors->any())
    <div class="mb-4 bg-rose-50 border border-rose-200 rounded-lg p-4">
        <div class="flex items-center gap-2 mb-2">
            <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-xs font-bold text-rose-700">Terdapat kesalahan:</span>
        </div>
        <ul class="text-2xs text-rose-600 space-y-0.5 pl-6 list-disc">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="bg-slate-900 px-5 py-3">
            <div class="flex items-center gap-3 text-white">
                <div class="bg-white/10 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-sm">{{ isset($kehadiran) ? 'Mode Edit Data' : 'Formulir Guru Piket' }}</h2>
                    <p class="text-slate-400 text-2xs font-semibold uppercase tracking-wider mt-0.5">SMA Negeri 23 Bandung • v2.3</p>
                </div>
            </div>
        </div>

        <form action="{{ isset($kehadiran) ? route('kehadiran.update', $kehadiran->id) : route('kehadiran.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            @if(isset($kehadiran)) @method('PUT') @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Tanggal -->
                <div class="space-y-1">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Piket</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $kehadiran->tanggal ?? date('Y-m-d')) }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-semibold text-slate-700">
                </div>

                <!-- Jam Ke -->
                <div class="space-y-1">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Jam Pelajaran Ke</label>
                    <input type="number" name="jam_ke" min="0" max="12" placeholder="0 = Piket/Jaga, 1–12 = Jam Pelajaran"
                           value="{{ old('jam_ke', $kehadiran->jam_ke ?? '') }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-semibold placeholder-slate-300">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Kelas -->
                <div class="space-y-1">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Pilih Kelas</label>
                    <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-semibold text-slate-700">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $kehadiran->kelas_id ?? '') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Guru -->
                <div class="space-y-1">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Guru Pengajar</label>
                    <select name="guru_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-semibold text-slate-700">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id }}" {{ old('guru_id', $kehadiran->guru_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama_guru }} [{{ $g->kode_guru }}]</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- v2.3: Lama Jam Pelajaran (1-4 JP) --}}
            <div class="space-y-1">
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">
                    Lama Jam Pelajaran (JP) <span class="text-rose-400">*</span>
                </label>
                <div class="flex items-center gap-3">
                    <div class="flex-1">
                        <input type="number" name="lama_jam" min="1" max="4" 
                               value="{{ old('lama_jam', $kehadiran->lama_jam ?? 1) }}"
                               placeholder="1-4 JP"
                               class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-semibold text-slate-700"
                               id="input-lama-jam">
                    </div>
                    <div class="flex gap-1">
                        @for($jp = 1; $jp <= 4; $jp++)
                        <button type="button" 
                                onclick="document.getElementById('input-lama-jam').value={{ $jp }}"
                                class="px-3 py-2 text-xs font-bold rounded-lg border transition-all
                                       {{ old('lama_jam', $kehadiran->lama_jam ?? 1) == $jp ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                            {{ $jp }} JP
                        </button>
                        @endfor
                    </div>
                </div>
                <p class="text-2xs text-slate-400 mt-0.5">Jumlah jam pelajaran yang diajar (1 JP = 45 menit, maks. 4 JP per sesi)</p>
            </div>

            <!-- Status Group -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Status Kehadiran</label>
                    <div class="grid grid-cols-1 gap-1.5">
                        @foreach(['Hadir', 'Mendampingi', 'Tidak Hadir'] as $st)
                        <label class="flex items-center gap-2.5 px-3 py-2 bg-slate-50 rounded-lg cursor-pointer hover:bg-indigo-50 transition-colors group border border-slate-100">
                            <input type="radio" name="status_kehadiran" value="{{ $st }}" 
                                   {{ old('status_kehadiran', $kehadiran->status_kehadiran ?? 'Hadir') == $st ? 'checked' : '' }} 
                                   class="w-3.5 h-3.5 text-slate-900 focus:ring-offset-0 border-slate-300">
                            <span class="text-xs font-semibold text-slate-600 group-hover:text-indigo-700">{{ $st }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Status Tugas</label>
                    <div class="grid grid-cols-1 gap-1.5">
                        @foreach(['Ada', 'Tidak Ada'] as $tg)
                        <label class="flex items-center gap-2.5 px-3 py-2 bg-slate-50 rounded-lg cursor-pointer hover:bg-indigo-50 transition-colors group border border-slate-100">
                            <input type="radio" name="status_tugas" value="{{ $tg }}" 
                                   {{ old('status_tugas', $kehadiran->status_tugas ?? 'Ada') == $tg ? 'checked' : '' }} 
                                   class="w-3.5 h-3.5 text-slate-900 focus:ring-offset-0 border-slate-300">
                            <span class="text-xs font-semibold text-slate-600 group-hover:text-indigo-700">Tugas {{ $tg }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Keterangan -->
            <div class="space-y-1">
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="3" placeholder="Misal: Izin sakit, tugas dikirim via Google Classroom..." 
                          class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-slate-300 transition-all font-medium placeholder-slate-300">{{ old('keterangan', $kehadiran->keterangan ?? '') }}</textarea>
            </div>

            <div class="pt-2 flex gap-3">
                <a href="{{ route('kehadiran.index') }}" class="flex-1 bg-slate-100 text-slate-600 font-semibold py-2.5 rounded-lg transition-all hover:bg-slate-200 text-center text-xs">
                    Batal
                </a>
                <button type="submit" class="flex-[2] bg-slate-900 hover:bg-black text-white font-semibold py-2.5 rounded-lg transition-all active:scale-95 flex items-center justify-center gap-2 text-xs">
                    {{ isset($kehadiran) ? 'Simpan Perubahan' : 'Simpan Rekap Kehadiran' }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
