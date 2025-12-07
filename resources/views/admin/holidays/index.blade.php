@extends('layout.app')

@section('title', 'Holiday Calendar')
@section('header_title', 'Holiday Calendar')
@section('breadcrumb', 'Time Management')

@section('content')

    <div x-data="{ deleteModalOpen: false, deleteAction: '' }">

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <div class="relative w-full md:w-72">
                <form method="GET" action="{{ route('admin.holidays.index') }}">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 shadow-sm"
                        placeholder="Search Holiday...">
                </form>
            </div>

            <a href="{{ route('admin.holidays.create') }}"
                class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-violet-600/20 flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Holiday
            </a>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Holiday Name</th>
                            <th class="px-6 py-4">Description</th>
                            <th class="px-6 py-4">Day</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($holidays as $holiday)
                            <tr class="group hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-red-50 flex flex-col items-center justify-center text-red-600 border border-red-100 shadow-sm">
                                            <span
                                                class="text-[10px] font-bold uppercase leading-none">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('M') }}</span>
                                            <span
                                                class="text-lg font-bold leading-none">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('d') }}</span>
                                        </div>
                                        <span
                                            class="font-mono text-slate-500 text-xs">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-700">{{ $holiday->title }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-500 max-w-xs truncate">
                                    {{ $holiday->description ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-full text-xs font-bold">
                                        {{ \Carbon\Carbon::parse($holiday->holiday_date)->format('l') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.holidays.show', $holiday->id) }}"
                                            class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.holidays.edit', $holiday->id) }}"
                                            class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button
                                            @click="deleteModalOpen = true; deleteAction = '{{ route('admin.holidays.destroy', $holiday->id) }}'"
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
                {{ $holidays->links() }}
            </div>
        </div>

        <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div
                                    class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                    <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-base font-semibold leading-6 text-slate-900">Delete Holiday?</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-slate-500">Are you sure you want to remove this date from the
                                            holiday calendar?</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                            <form :action="deleteAction" method="POST" class="w-full sm:w-auto">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">Yes,
                                    Delete</button>
                            </form>
                            <button type="button" @click="deleteModalOpen = false"
                                class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
