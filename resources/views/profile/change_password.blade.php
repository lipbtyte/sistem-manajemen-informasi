@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="bg-white p-2 rounded-lg border border-slate-100 hover:bg-slate-50 transition-all">
            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Ubah Password</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui kata sandi akun Anda</p>
        </div>
    </div>

    {{-- Error Display --}}
    @if($errors->any())
    <div class="bg-rose-50 border border-rose-100 rounded-xl p-4">
        <div class="flex items-start gap-2.5">
            <svg class="w-4 h-4 text-rose-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <ul class="text-xs text-rose-600 font-medium space-y-0.5">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        {{-- User Info Header --}}
        <div class="bg-slate-900 px-5 py-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-sm font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div>
                    <p class="text-sm font-bold text-white leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-2xs text-slate-400 mt-0.5">{{ auth()->user()->email }}</p>
                </div>
                @php
                    $rb = match(auth()->user()->role) {
                        'admin'            => 'bg-indigo-500/20 text-indigo-300',
                        'manajemen_guru'   => 'bg-emerald-500/20 text-emerald-300',
                        'sekretaris_kelas' => 'bg-amber-500/20 text-amber-300',
                        default            => 'bg-slate-500/20 text-slate-300',
                    };
                @endphp
                <span class="ml-auto px-2 py-0.5 rounded text-2xs font-bold uppercase {{ $rb }}">
                    {{ str_replace('_', ' ', auth()->user()->role) }}
                </span>
            </div>
        </div>

        <form action="{{ route('profile.password.update') }}" method="POST" class="p-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1">
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Password Lama</label>
                <div class="relative">
                    <input type="password" name="password_lama" id="pwLama" required
                           class="w-full bg-slate-50 border @error('password_lama') border-rose-300 bg-rose-50 @else border-slate-200 @enderror rounded-lg px-3 py-2 text-xs font-semibold focus:ring-1 focus:ring-slate-300 pr-9">
                    <button type="button" onclick="togglePw('pwLama', this)" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
                @error('password_lama')<p class="text-2xs text-rose-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="h-px bg-slate-100"></div>

            <div class="space-y-1">
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Password Baru <span class="text-slate-300">(min. 8 karakter)</span></label>
                <div class="relative">
                    <input type="password" name="password_baru" id="pwBaru" required minlength="8"
                           class="w-full bg-slate-50 border @error('password_baru') border-rose-300 bg-rose-50 @else border-slate-200 @enderror rounded-lg px-3 py-2 text-xs font-semibold focus:ring-1 focus:ring-slate-300 pr-9">
                    <button type="button" onclick="togglePw('pwBaru', this)" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>

            <div class="space-y-1">
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider">Konfirmasi Password Baru</label>
                <div class="relative">
                    <input type="password" name="password_baru_confirmation" id="pwKonfirmasi" required minlength="8"
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold focus:ring-1 focus:ring-slate-300 pr-9">
                    <button type="button" onclick="togglePw('pwKonfirmasi', this)" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>

            <div class="bg-amber-50 border border-amber-100 rounded-lg p-3 flex items-start gap-2">
                <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-2xs font-medium text-amber-700">Setelah mengubah password, Anda mungkin perlu login ulang pada perangkat lain.</p>
            </div>

            <div class="flex gap-3 pt-1">
                <a href="{{ url()->previous() }}" class="flex-1 py-2 bg-slate-100 text-slate-600 font-semibold rounded-lg text-xs text-center hover:bg-slate-200 transition-all">
                    Batal
                </a>
                <button type="submit" class="flex-[2] bg-slate-900 hover:bg-black text-white font-semibold py-2.5 rounded-lg text-xs transition-all active:scale-95 flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endsection
