@extends('layout.app')

@section('title', 'Log Details')
@section('header_title', 'Audit Log Details')
@section('breadcrumb', 'System')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.activity-logs.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
        <i class="fa-solid fa-arrow-left"></i> Back to Logs
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-5">
            <i class="fa-solid fa-shield-halved text-9xl text-slate-800"></i>
        </div>

        <h2 class="text-xl font-bold text-slate-800 mb-6">Activity Information</h2>

        <div class="space-y-6">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase mb-2">Actor (User)</p>
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($activityLog->user->name ?? 'System') }}&background=random&color=fff" class="w-12 h-12 rounded-full border-2 border-slate-100 shadow-sm">
                    <div>
                        <p class="font-bold text-slate-700 text-lg">{{ $activityLog->user->name ?? 'System / Guest' }}</p>
                        <p class="text-xs text-slate-400">{{ $activityLog->user->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Action Performed</p>
                    <p class="text-sm font-bold text-slate-800 bg-slate-50 px-3 py-2 rounded-lg inline-block border border-slate-200">
                        {{ $activityLog->action }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Description / Changes</p>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 text-sm text-slate-600 leading-relaxed font-mono">
                        {{ $activityLog->description ?? 'No description provided.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-server text-violet-600"></i> Technical Metadata
            </h3>

            <div class="space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm text-slate-500">Timestamp</span>
                    <span class="text-sm font-bold text-slate-700 font-mono">{{ $activityLog->created_at->format('d M Y, H:i:s') }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm text-slate-500">IP Address</span>
                    <span class="text-sm font-bold text-slate-700 font-mono">{{ $activityLog->ip_address ?? 'Unknown' }}</span>
                </div>
                <div>
                    <span class="text-sm text-slate-500 block mb-2">User Agent (Browser/Device)</span>
                    <p class="text-xs text-slate-600 bg-slate-100 p-3 rounded-lg font-mono break-all border border-slate-200">
                        {{ $activityLog->user_agent ?? 'Unknown' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex gap-3">
            <i class="fa-solid fa-circle-info text-blue-600 mt-1"></i>
            <div>
                <h4 class="text-sm font-bold text-blue-800">Audit Trail</h4>
                <p class="text-xs text-blue-700 mt-1">
                    This record serves as an immutable audit trail for system activities. It cannot be modified.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
