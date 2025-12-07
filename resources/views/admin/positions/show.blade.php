@extends('layout.app')

@section('title', 'Position Details | OrnotAttendance')
@section('header_title', 'Position Details')
@section('breadcrumb', 'Organization Structure')

@section('content')

    <div x-data="{ deleteModalOpen: false, deleteAction: '' }">

        <div class="mb-6">
            <a href="{{ route('admin.positions.index') }}"
               class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="space-y-6">

                <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <i class="fa-solid fa-briefcase text-9xl text-slate-800"></i>
                    </div>

                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 rounded-full bg-violet-50 text-violet-600 text-xs font-bold mb-4 border border-violet-100">
                            {{ $position->division->name ?? 'No Division' }}
                        </span>

                        <h2 class="text-2xl font-bold text-slate-800 mb-1">{{ $position->name }}</h2>
                        <p class="text-sm text-slate-500">Created on {{ $position->created_at->format('d M Y') }}</p>

                        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Total Staff</p>
                                <p class="text-2xl font-bold text-slate-700">{{ $position->users->count() }}</p>
                            </div>
                            <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.positions.edit', $position->id) }}"
                       class="flex items-center justify-center gap-2 py-3 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50 transition shadow-sm">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <button @click="deleteModalOpen = true; deleteAction = '{{ route('admin.positions.destroy', $position->id) }}'"
                            class="flex items-center justify-center gap-2 py-3 rounded-xl bg-red-50 text-red-600 border border-red-100 text-sm font-bold hover:bg-red-100 transition shadow-sm">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </div>

            </div>

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                    <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                        <i class="fa-solid fa-money-check-dollar text-emerald-600"></i> Compensation Package
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase mb-3 tracking-wider">Monthly (Fixed)</p>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">Basic Salary</p>
                                    <p class="text-lg font-bold text-slate-800 font-mono">
                                        Rp {{ number_format($position->basic_salary, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">Position Allowance</p>
                                    <p class="text-lg font-bold text-slate-800 font-mono">
                                        Rp {{ number_format($position->position_allowance, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase mb-3 tracking-wider">Daily (Variable)</p>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">Meal Allowance</p>
                                    <p class="text-lg font-bold text-slate-800 font-mono">
                                        Rp {{ number_format($position->daily_meal_allowance, 0, ',', '.') }}<span class="text-xs text-slate-400 font-sans">/day</span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">Transport Allowance</p>
                                    <p class="text-lg font-bold text-slate-800 font-mono">
                                        Rp {{ number_format($position->daily_transportation_allowance, 0, ',', '.') }}<span class="text-xs text-slate-400 font-sans">/day</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-lg text-slate-800">Employees in this Position</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                                <tr>
                                    <th class="px-8 py-3">Name</th>
                                    <th class="px-6 py-3">Phone</th>
                                    <th class="px-6 py-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($position->users as $user)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&color=fff"
                                                 class="w-8 h-8 rounded-full border border-slate-100">
                                            <div>
                                                <p class="font-bold text-slate-700">{{ $user->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->phone ?? '-' }}</td>
                                    <td class="px-6 py-4 text-right">
                                        @if($user->is_active)
                                            <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold bg-green-100 text-green-700">Active</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold bg-red-100 text-red-700">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-6 text-center text-slate-400 italic">
                                        No employees currently assigned to this position.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                    <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-base font-semibold leading-6 text-slate-900">Delete Position?</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-slate-500">
                                            Are you sure you want to delete <strong>{{ $position->name }}</strong>?
                                            This action cannot be undone.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                            <form :action="deleteAction" method="POST" class="w-full sm:w-auto">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">
                                    Yes, Delete
                                </button>
                            </form>
                            <button type="button" @click="deleteModalOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-all">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
