@extends('layout.user')

@section('title', 'My Profile | Employee Profile')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200/60 overflow-hidden relative mb-8">
        <div class="h-32 bg-gradient-to-r from-slate-800 to-slate-900"></div>

        <div class="px-8 pb-8">
            <div class="relative flex flex-col sm:flex-row items-center sm:items-end -mt-12 mb-6 gap-6">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&color=fff&size=128"
                     class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover bg-white">

                <div class="text-center sm:text-left flex-1">
                    <h1 class="text-3xl font-bold text-slate-800">{{ $user->name }}</h1>
                    <p class="text-slate-500 font-medium">{{ $user->position->name ?? 'Employee' }}</p>
                </div>

                <div class="mb-2">
                    <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200 flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        Active Employee
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border-t border-slate-100 pt-6">
                <div class="text-center p-4 bg-slate-50 rounded-2xl">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Employee ID</p>
                    <p class="font-mono font-bold text-slate-700">{{ $user->nik }}</p>
                </div>
                <div class="text-center p-4 bg-slate-50 rounded-2xl">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Joined Since</p>
                    <p class="font-bold text-slate-700">{{ $user->join_date ? \Carbon\Carbon::parse($user->join_date)->format('M Y') : '-' }}</p>
                </div>
                <div class="text-center p-4 bg-slate-50 rounded-2xl">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Division</p>
                    <p class="font-bold text-slate-700">{{ $user->position->division->name ?? '-' }}</p>
                </div>
                <div class="text-center p-4 bg-slate-50 rounded-2xl">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Location</p>
                    <p class="font-bold text-slate-700">{{ $user->office->name ?? 'HQ' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-lg text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-regular fa-address-card text-violet-600"></i> Personal Details
            </h3>

            <div class="space-y-5">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Email Address</p>
                    <p class="text-sm font-medium text-slate-700">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Phone Number</p>
                    <p class="text-sm font-medium text-slate-700">{{ $user->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Place, Date of Birth</p>
                    <p class="text-sm font-medium text-slate-700">
                        {{ $user->birth_place }}, {{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d F Y') : '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Home Address</p>
                    <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $user->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-lg text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-wallet text-emerald-600"></i> Financial Info
            </h3>

            <div class="space-y-5">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Bank Name</p>
                    <p class="text-sm font-medium text-slate-700">{{ $user->bank_name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Account Number</p>
                    <p class="text-sm font-mono font-bold text-slate-700 tracking-wide">{{ $user->bank_account_number ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Account Holder</p>
                    <p class="text-sm font-medium text-slate-700">{{ $user->bank_account_holder ?? '-' }}</p>
                </div>
                <div class="pt-4 border-t border-slate-100 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">NPWP</p>
                        <span class="text-xs font-bold px-2 py-1 rounded {{ $user->has_npwp ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $user->has_npwp ? 'Available' : 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">PTKP Status</p>
                        <span class="text-xs font-bold bg-slate-100 text-slate-600 px-2 py-1 rounded">{{ $user->status_ptkp }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-8 text-center">
        <p class="text-xs text-slate-400">Need to update your info? Please contact HR Department.</p>
    </div>

</div>

@endsection
