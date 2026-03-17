@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Audit Logs</h1>
        <p class="text-xs text-slate-500 mt-0.5">Monitoring aktivitas pengguna dan perubahan data sistem.</p>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl border border-slate-100 p-3">
        <form action="{{ route('admin.audit_logs') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Pengguna</label>
                <select name="user_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Modul</label>
                <select name="module" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold focus:ring-1 focus:ring-slate-300">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-2xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Cari Aktivitas</label>
                <input type="text" name="aktivitas" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-semibold focus:ring-1 focus:ring-slate-300 placeholder-slate-300" placeholder="e.g. LOGIN, INSERT..." value="{{ request('aktivitas') }}">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-black text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all active:scale-95">
                    Filter
                </button>
                <a href="{{ route('admin.audit_logs') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-500 p-2 rounded-lg transition-all">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" /></svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Timestamp</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">User</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Module</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Activity</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">Context</th>
                        <th class="px-4 py-2.5 text-2xs font-bold text-slate-400 uppercase tracking-wider">IP Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-4 py-2.5 whitespace-nowrap">
                            <div class="text-xs font-semibold text-slate-800">{{ $log->created_at->translatedFormat('d M Y') }}</div>
                            <div class="text-2xs font-semibold text-slate-400 mt-0.5">{{ $log->created_at->format('H:i:s') }}</div>
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="text-xs font-semibold text-slate-800">{{ $log->user->name ?? 'System' }}</div>
                            <div class="text-2xs text-slate-400 mt-0.5 uppercase">{{ $log->user->role ?? 'N/A' }}</div>
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold bg-slate-50 text-slate-600 border border-slate-100">
                                {{ $log->module ?: 'General' }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 whitespace-nowrap">
                            @php
                                $actStyle = match(true) {
                                    str_contains($log->aktivitas, 'CREATE') || str_contains($log->aktivitas, 'INSERT') => 'bg-emerald-50 text-emerald-600',
                                    str_contains($log->aktivitas, 'UPDATE') => 'bg-blue-50 text-blue-600',
                                    str_contains($log->aktivitas, 'DELETE') => 'bg-rose-50 text-rose-600',
                                    str_contains($log->aktivitas, 'LOGIN') => 'bg-indigo-50 text-indigo-600',
                                    default => 'bg-slate-50 text-slate-500'
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $actStyle }}">
                                {{ $log->aktivitas }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            <p class="text-xs text-slate-500 line-clamp-2 max-w-[200px]">{{ $log->description }}</p>
                            @if($log->entity_type)
                                <p class="text-2xs text-slate-300 mt-0.5 uppercase">{{ class_basename($log->entity_type) }} #{{ $log->entity_id }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="text-2xs font-semibold text-slate-600">{{ $log->ip_address }}</div>
                            <div class="text-2xs text-slate-300 mt-0.5 truncate max-w-[120px]" title="{{ $log->user_agent }}">{{ $log->user_agent }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center">
                            <div class="flex flex-col items-center">
                                <div class="bg-slate-50 p-3 rounded-full mb-2 text-slate-300">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                </div>
                                <p class="text-xs font-semibold text-slate-500">No activity logs found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($logs->hasPages())
    <div>{{ $logs->links() }}</div>
    @endif
</div>
@endsection
