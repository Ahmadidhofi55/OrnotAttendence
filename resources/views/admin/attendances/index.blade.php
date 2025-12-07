@extends('layout.app')

@section('title', 'Attendance Log')
@section('header_title', 'Attendance Log')
@section('breadcrumb', 'Time Management')

@section('content')

<div x-data="{ deleteModalOpen: false, deleteAction: '' }">

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">

        <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
            <div class="relative w-full md:w-64">
                <form method="GET" action="{{ route('admin.attendances.index') }}">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 shadow-sm"
                           placeholder="Search Employee...">
                </form>
            </div>
            <div class="relative w-full md:w-48">
                <form method="GET" action="{{ route('admin.attendances.index') }}">
                    <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()"
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 shadow-sm text-slate-600">
                </form>
            </div>
        </div>

        <button class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-xl hover:bg-slate-50 transition shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-download"></i> Export CSV
        </button>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Clock In</th>
                        <th class="px-6 py-4">Clock Out</th>
                        <th class="px-6 py-4">Duration</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($attendances as $log)
                    <tr class="group hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($log->user->name) }}&background=random&color=fff"
                                     class="w-8 h-8 rounded-full border border-slate-100">
                                <div>
                                    <p class="font-bold text-slate-700">{{ $log->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $log->user->position->name ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-600">
                            {{ $log->date->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-100">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                                {{ \Carbon\Carbon::parse($log->clock_in_time)->format('H:i') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($log->clock_out_time)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-100">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                    {{ \Carbon\Carbon::parse($log->clock_out_time)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400 italic">--:--</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-500">
                            {{ $log->work_duration }}
                        </td>
                        <td class="px-6 py-4">
                            @if($log->status == 'late')
                                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded">Late</span>
                            @else
                                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">On Time</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.attendances.show', $log->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <button @click="deleteModalOpen = true; deleteAction = '{{ route('admin.attendances.destroy', $log->id) }}'"
                                        class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $attendances->links() }}
        </div>
    </div>

    <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" role="dialog" aria-modal="true">
        <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-slate-900">Delete Record?</h3>
                                <div class="mt-2"><p class="text-sm text-slate-500">Are you sure you want to delete this attendance log? This cannot be undone.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <form :action="deleteAction" method="POST" class="w-full sm:w-auto">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto">Yes, Delete</button>
                        </form>
                        <button type="button" @click="deleteModalOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
