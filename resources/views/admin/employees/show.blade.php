@extends('layout.app')

@section('title', 'Employee Details | OrnotAttendance')
@section('header_title', 'Employee Details')
@section('breadcrumb', 'Personal Information')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.employees.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
            <i class="fa-solid fa-arrow-left"></i> Exit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] p-6 border border-slate-200/60 shadow-sm text-center relative overflow-hidden">

                <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-violet-600 to-indigo-600"></div>

                <div class="relative inline-block mt-8 mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=fff&color=7c3aed&size=128&bold=true"
                         class="w-28 h-28 rounded-full border-4 border-white shadow-lg object-cover mx-auto relative z-10">

                    <span class="absolute bottom-1 right-1 px-3 py-1 rounded-full text-[10px] font-bold border-2 border-white z-20
                        {{ $employee->is_active ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                        {{ $employee->is_active ? 'ACTIVE' : 'INACTIVE' }}
                    </span>
                </div>

                <h2 class="text-xl font-bold text-slate-800">{{ $employee->name }}</h2>
                <p class="text-sm text-slate-500">{{ $employee->position->name ?? 'No Position' }}</p>
                <p class="text-xs text-slate-400 mt-1 font-mono">{{ $employee->nik ?? '-' }}</p>

                <div class="mt-6 space-y-3 text-left">
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-violet-600 shadow-sm">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-[10px] text-slate-400 uppercase font-bold">Email</p>
                            <p class="text-xs font-semibold text-slate-700 truncate" title="{{ $employee->email }}">{{ $employee->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-violet-600 shadow-sm">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-bold">Phone</p>
                            <p class="text-xs font-semibold text-slate-700">{{ $employee->phone ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.employees.edit', $employee->id) }}"
                       class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <button x-data @click="$dispatch('open-delete-modal', '{{ route('admin.employees.destroy', $employee->id) }}')"
                            class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-red-50 text-red-600 border border-red-100 text-xs font-bold hover:bg-red-100 transition">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-6 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2 text-sm">
                    <i class="fa-solid fa-shield-halved text-violet-600"></i> Account Information
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between border-b border-slate-50 pb-2">
                        <span class="text-xs text-slate-500">Access Role</span>
                        <span class="text-xs font-bold text-slate-700 uppercase bg-slate-100 px-2 py-0.5 rounded">{{ $employee->role }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-2">
                        <span class="text-xs text-slate-500">Joined Since</span>
                        <span class="text-xs font-bold text-slate-700">
                            {{ $employee->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-briefcase text-violet-600"></i>Employee Data
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Division</p>
                        <p class="text-sm font-semibold text-slate-700">{{ $employee->position->division->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Position</p>
                        <p class="text-sm font-semibold text-slate-700">{{ $employee->position->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Office Location</p>
                        <p class="text-sm font-semibold text-slate-700">
                            <i class="fa-solid fa-building text-slate-300 mr-1"></i>
                            {{ $employee->office->name ?? 'Pusat' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Join Date</p>
                        <p class="text-sm font-semibold text-slate-700">
                            {{ \Carbon\Carbon::parse($employee->join_date)->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-[10px] text-violet-600 font-medium mt-0.5">
                            Length of service: {{ \Carbon\Carbon::parse($employee->join_date)->diffForHumans(null, true) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-address-card text-violet-600"></i> Personal Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Place, Date of Birth</p>
                        <p class="text-sm font-semibold text-slate-700">
                            {{ $employee->birth_place ?? '-' }},
                            {{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Emergency Contact</p>
                        <p class="text-sm font-semibold text-slate-700">{{ $employee->emergency_contact ?? '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Residential Address</p>
                        <p class="text-sm font-semibold text-slate-700 leading-relaxed">{{ $employee->address ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-money-check-dollar text-violet-600"></i> Payroll & Finance
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-y-6 gap-x-4">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Bank Name</p>
                        <p class="text-sm font-semibold text-slate-700">{{ $employee->bank_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Account Number</p>
                        <p class="text-sm font-semibold text-slate-700 font-mono tracking-wide">{{ $employee->bank_account_number ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Account Holder</p>
                        <p class="text-sm font-semibold text-slate-700">{{ $employee->bank_account_holder ?? '-' }}</p>
                    </div>
                    <div class="md:col-span-3 grid grid-cols-2 gap-4 pt-4 border-t border-slate-50">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">NPWP</p>
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded text-[10px] font-bold {{ $employee->has_npwp ? 'bg-blue-50 text-blue-600' : 'bg-slate-100 text-slate-500' }}">
                                <i class="fa-solid {{ $employee->has_npwp ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                {{ $employee->has_npwp ? 'Registered' : 'None' }}
                            </span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">Status PTKP</p>
                            <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                                {{ $employee->status_ptkp ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div x-data="{ open: false, action: '' }"
         @open-delete-modal.window="open = true; action = $event.detail"
         x-show="open" style="display: none;" class="relative z-[999]">

        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4">
                <div x-show="open" @click.outside="open = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">

                    <div class="text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 mb-4">
                            <i class="fa-solid fa-trash text-red-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Delete Employe?</h3>
                        <p class="text-sm text-slate-500 mt-2">Deleted data cannot be recovered.</p>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button @click="open = false" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50">Cancel</button>
                        <form :action="action" method="POST" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 text-white font-bold text-sm hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
