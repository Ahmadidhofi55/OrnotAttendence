@extends('layout.app')

@section('title', 'Activity Logs')
@section('header_title', 'System Audit Logs')
@section('breadcrumb', 'System')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">

    <div class="relative w-full md:w-72">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}">
            <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 shadow-sm"
                   placeholder="Search Action, IP, User...">
        </form>
    </div>

    <div class="text-xs text-slate-500 font-medium">
        Total Records: {{ $logs->total() }}
    </div>
</div>

<div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Action</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4">IP Address</th>
                    <th class="px-6 py-4">Time</th>
                    <th class="px-6 py-4 text-right">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($logs as $log)
                <tr class="group hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-xs border border-slate-200">
                                {{ substr($log->user->name ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <span class="block font-bold text-slate-700">{{ $log->user->name ?? 'System/Guest' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $log->user->role ?? '-' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2 py-1 rounded border border-slate-200">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-500 truncate max-w-xs">
                        {{ $log->description ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-slate-500 font-mono text-xs">
                        {{ $log->ip_address ?? 'Unknown' }}
                    </td>
                    <td class="px-6 py-4 text-slate-500 text-xs">
                        {{ $log->created_at->format('d M Y H:i') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.activity-logs.show', $log->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $logs->links() }}
    </div>
</div>

@endsection
