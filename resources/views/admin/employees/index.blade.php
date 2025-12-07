@extends('layout.app')

@section('title', 'Employee Data | OrnotAttendence')
@section('header_title', 'Employee Data')
@section('breadcrumb', 'Employee')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
        <div class="relative w-full md:w-72">
            <form method="GET" action="{{ route('admin.employees.index') }}">
                <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition shadow-sm"
                    placeholder="Find Name / NIK...">
            </form>
        </div>

        <a href="{{ route('admin.employees.create') }}"
            class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-violet-600/20 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>Create Employee
        </a>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden"  x-data="{ deleteModalOpen: false, deleteAction: '' }">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">NIK & Position</th>
                        <th class="px-6 py-4">Contact</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($employees as $emp)
                        <tr class="group hover:bg-slate-50 transition duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($emp->name) }}&background=random&color=fff"
                                        class="w-10 h-10 rounded-full border border-slate-100 object-cover">
                                    <div>
                                        <p class="font-bold text-slate-700 group-hover:text-violet-700 transition">
                                            {{ $emp->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $emp->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p
                                    class="font-mono text-xs font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded w-fit mb-1">
                                    {{ $emp->nik ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $emp->position->name ?? 'Belum ada posisi' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <i class="fa-solid fa-phone text-xs mr-1 text-slate-400"></i> {{ $emp->phone ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($emp->is_active)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.employees.show', $emp->id) }}"
                                        class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.employees.edit', $emp->id) }}"
                                        class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button
                                        @click="deleteModalOpen = true; deleteAction = '{{ route('admin.employees.destroy', $emp->id) }}'"
                                        class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition group"
                                        title="Hapus Karyawan">
                                        <i class="fa-solid fa-trash group-hover:scale-110 transition-transform"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $employees->links() }}
        </div>
        <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">

            <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">

                    <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div
                                    class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                    <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
                                </div>

                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-base font-semibold leading-6 text-slate-900" id="modal-title">Delete Employee Data?</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-slate-500">
                                            Are you sure you want to permanently delete this data? This action<strong
                                                class="text-red-600">cannot be canceled</strong>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">

                            <form :action="deleteAction" method="POST" class="w-full sm:w-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all hover:shadow-lg hover:shadow-red-500/30">
                                    Yes, Delete
                                </button>
                            </form>

                            <button type="button" @click="deleteModalOpen = false"
                                class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-all">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
