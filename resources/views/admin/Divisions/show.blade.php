@extends('layout.app')

@section('title', 'Division Details')
@section('header_title', 'Division Details')
@section('breadcrumb', 'Organization Structure')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.divisions.index') }}"
            class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div x-data="{ deleteModalOpen: false }" class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-5">
                    <i class="fa-solid fa-building text-9xl text-slate-800"></i>
                </div>

                <h2 class="text-2xl font-bold text-slate-800 mb-2">{{ $division->name }}</h2>
                <p class="text-sm text-slate-500 leading-relaxed">
                    {{ $division->description ?? 'No description available.' }}</p>

                <div class="mt-8 pt-6 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-400 uppercase">Total Positions</span>
                        <span class="text-xl font-bold text-slate-700">{{ $division->positions->count() }}</span>
                    </div>
                    @php
                        $totalEmployees = $division->positions->sum(function ($pos) {
                            return $pos->users->count();
                        });
                    @endphp
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase">Total Employees</span>
                        <span class="text-xl font-bold text-slate-700">{{ $totalEmployees }}</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('admin.divisions.edit', $division->id) }}"
                    class="flex items-center justify-center gap-2 py-3 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50 transition shadow-sm">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>

                <button @click="deleteModalOpen = true"
                    class="flex items-center justify-center gap-2 py-3 rounded-xl bg-red-50 text-red-600 border border-red-100 text-sm font-bold hover:bg-red-100 transition shadow-sm">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-lg text-slate-800">Positions in this Division</h3>
                    <a href="{{ route('admin.positions.create') }}"
                        class="text-xs font-bold text-violet-600 hover:underline">+ Create Position</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                            <tr>
                                <th class="px-8 py-3">Position Name</th>
                                <th class="px-6 py-3 text-right">Basic Salary</th>
                                <th class="px-6 py-3 text-center">Employees</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($division->positions as $pos)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-8 py-4 font-bold text-slate-700">{{ $pos->name }}</td>
                                    <td class="px-6 py-4 text-right font-mono text-slate-600">
                                        Rp {{ number_format($pos->basic_salary, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span
                                            class="bg-slate-100 text-slate-500 px-2 py-1 rounded text-xs font-bold">{{ $pos->users->count() }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.positions.show', $pos->id) }}"
                                            class="text-violet-600 hover:underline text-xs font-bold">Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-6 text-center text-slate-400 italic">No positions
                                        found in this division.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">

            <div x-show="deleteModalOpen" x-transition.opacity
                class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div
                                    class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                    <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-base font-semibold leading-6 text-slate-900">Delete Division?</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-slate-500">
                                            Are you sure you want to delete <strong>{{ $division->name }}</strong>?
                                            This might affect all positions linked to it.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                            <form action="{{ route('admin.divisions.destroy', $division->id) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">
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
