@extends('layout.app')

@section('title', 'My Profile | OrnotAttendance')
@section('header_title', 'My Profile')
@section('breadcrumb', 'Account Settings')

@section('content')

<div x-data="{ currentTab: 'general' }">

    <div class="relative rounded-[2rem] overflow-hidden bg-white shadow-sm border border-slate-200/60 mb-6">
        <div class="h-32 bg-gradient-to-r from-violet-600 to-indigo-600 relative">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        </div>

        <div class="px-8 pb-6">
            <div class="relative flex flex-col md:flex-row items-end -mt-12 mb-4 gap-6">

                <div class="relative group">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=fff&color=7c3aed&size=128"
                         class="w-32 h-32 rounded-[2rem] border-4 border-white shadow-lg object-cover bg-white">

                    <button class="absolute bottom-0 right-0 p-2 bg-slate-900 text-white rounded-xl shadow-lg hover:bg-violet-600 transition-colors cursor-pointer group-hover:scale-110 duration-200">
                        <i class="fa-solid fa-camera text-xs"></i>
                    </button>
                </div>

                <div class="flex-1 mb-2">
                    <h1 class="text-2xl font-bold text-slate-800">{{ auth()->user()->name }}</h1>
                    <div class="flex flex-wrap items-center gap-3 text-sm text-slate-500 mt-1">
                        <span class="flex items-center gap-1"><i class="fa-solid fa-briefcase text-slate-400"></i> {{ auth()->user()->position->name ?? 'No Position' }}</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-building text-slate-400"></i> {{ auth()->user()->position->division->name ?? 'General' }}</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot text-slate-400"></i> {{ auth()->user()->office->name ?? 'HQ' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex gap-6 border-b border-slate-100 mt-6">
                <button @click="currentTab = 'general'"
                        :class="currentTab === 'general' ? 'text-violet-600 border-b-2 border-violet-600' : 'text-slate-500 hover:text-slate-700'"
                        class="pb-3 text-sm font-semibold transition-all">
                    General Info
                </button>
                <button @click="currentTab = 'security'"
                        :class="currentTab === 'security' ? 'text-violet-600 border-b-2 border-violet-600' : 'text-slate-500 hover:text-slate-700'"
                        class="pb-3 text-sm font-semibold transition-all">
                    Security & Password
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] p-6 border border-slate-200/60 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 mb-4 uppercase tracking-wider">Performance ({{ date('M Y') }})</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-slate-500">Attendance Rate</span>
                            <span class="font-bold text-slate-700">{{ $attendanceRate }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2">
                            <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $attendanceRate }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-2 gap-4 text-center">
                    <div>
                        <p class="text-2xl font-bold text-slate-800">{{ $user->leave_balance }}</p>
                        <p class="text-xs text-slate-400 uppercase font-bold mt-1">Leave Balance</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-800">{{ $pendingRequestsCount }}</p>
                        <p class="text-xs text-slate-400 uppercase font-bold mt-1">Pending Requests</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-6 border border-slate-200/60 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 mb-4 uppercase tracking-wider">Contact Details</h3>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 mt-1">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Email Address</p>
                            <p class="text-sm font-medium text-slate-700 break-all">{{ auth()->user()->email }}</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 mt-1">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Phone Number</p>
                            <p class="text-sm font-medium text-slate-700">{{ auth()->user()->phone ?? 'Not set' }}</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="lg:col-span-2">

            <div x-show="currentTab === 'general'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-slate-800">Edit Personal Information</h3>
                    </div>

                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ auth()->user()->name }}"
                                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all font-medium text-slate-700">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Job Title</label>
                                <input type="text" value="{{ auth()->user()->position->name ?? 'No Position' }}" disabled
                                       class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed">
                                <p class="text-[10px] text-slate-400 mt-1">*Contact HR to change this</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email Address</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}"
                                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all font-medium text-slate-700">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Phone</label>
                                <input type="text" name="phone" value="{{ auth()->user()->phone }}"
                                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all font-medium text-slate-700">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Bio / Address</label>
                                <textarea name="address" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all font-medium text-slate-700">{{ auth()->user()->address }}</textarea>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-slate-100">
                            <button type="submit" class="px-6 py-3 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition shadow-lg shadow-slate-900/20">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div x-show="currentTab === 'security'" style="display: none;" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-800 mb-2">Change Password</h3>
                    <p class="text-sm text-slate-500 mb-6">Ensure your account is using a long, random password to stay secure.</p>

                    <form action="{{ route('admin.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4 max-w-lg">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Current Password</label>
                                <input type="password" name="current_password" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">New Password</label>
                                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                            </div>
                        </div>

                        <div class="flex justify-end pt-6 mt-6 border-t border-slate-100">
                            <button type="submit" class="px-6 py-3 bg-violet-600 text-white font-bold rounded-xl hover:bg-violet-500 transition shadow-lg shadow-violet-500/20">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
