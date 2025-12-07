@extends('layout.app')

@section('title', 'Leave Requests')
@section('header_title', 'Leave Management')
@section('breadcrumb', 'Time Management')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
    <div class="flex p-1 bg-white border border-slate-200 rounded-xl">
        <a href="{{ route('admin.leaves.index') }}" class="px-4 py-2 text-sm font-bold rounded-lg {{ !request('status') ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:text-slate-900' }}">All</a>
        <a href="{{ route('admin.leaves.index', ['status' => 'pending']) }}" class="px-4 py-2 text-sm font-bold rounded-lg {{ request('status') == 'pending' ? 'bg-yellow-500 text-white shadow-md' : 'text-slate-500 hover:text-slate-900' }}">Pending</a>
        <a href="{{ route('admin.leaves.index', ['status' => 'approved']) }}" class="px-4 py-2 text-sm font-bold rounded-lg {{ request('status') == 'approved' ? 'bg-emerald-600 text-white shadow-md' : 'text-slate-500 hover:text-slate-900' }}">Approved</a>
    </div>

    <a href="{{ route('admin.leaves.create') }}" class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-violet-600/20 flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> New Request
    </a>
</div>

<div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Employee</th>
                    <th class="px-6 py-4">Leave Type</th>
                    <th class="px-6 py-4">Duration</th>
                    <th class="px-6 py-4">Request Date</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($leaves as $leave)
                <tr class="group hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($leave->user->name) }}&background=random&color=fff" class="w-8 h-8 rounded-full border border-slate-100">
                            <div>
                                <p class="font-bold text-slate-700">{{ $leave->user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $leave->user->position->name ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($leave->type == 'annual')
                            <span class="text-xs font-bold text-purple-600 bg-purple-50 px-2 py-1 rounded">Annual Leave</span>
                        @elseif($leave->type == 'sick')
                            <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded">Sick Leave</span>
                        @else
                            <span class="text-xs font-bold text-orange-600 bg-orange-50 px-2 py-1 rounded">Permit</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold text-slate-700">{{ $leave->days_count }} Days</span>
                            <span class="text-xs text-slate-400">{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M') }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-500 text-xs">
                        {{ $leave->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4">
                        @if($leave->status == 'approved')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">
                                <i class="fa-solid fa-check"></i> Approved
                            </span>
                        @elseif($leave->status == 'rejected')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200">
                                <i class="fa-solid fa-xmark"></i> Rejected
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">
                                <i class="fa-solid fa-clock"></i> Pending
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.leaves.show', $leave->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-violet-600 hover:border-violet-200 transition shadow-sm">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $leaves->links() }}
    </div>
</div>

@endsection