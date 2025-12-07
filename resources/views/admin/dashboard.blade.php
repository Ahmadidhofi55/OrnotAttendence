@extends('layout.app')

@section('title', 'Dashboard Admin | OrnotAttendance')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        <div
            class="lg:col-span-2 relative overflow-hidden rounded-[2rem] bg-[#1E1B4B] text-white p-8 shadow-2xl shadow-indigo-900/20 flex flex-col justify-center">
            <div class="relative z-10" x-data="{
                date: new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }),
                time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
            }" x-init="setInterval(() => time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }), 1000)">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">

                    <div class="flex items-center gap-3">
                        <span
                            class="px-3 py-1 rounded-full bg-white/10 border border-white/10 text-xs font-medium text-indigo-200 backdrop-blur-md">Admin
                            Portal</span>
                        <div
                            class="flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/10 border border-green-500/20 backdrop-blur-md">
                            <span class="flex h-2 w-2 relative">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            <span class="text-xs text-green-400 font-medium">System Online</span>
                        </div>
                    </div>

                    <div
                        class="flex items-center gap-4 text-indigo-100/90 bg-white/5 border border-white/10 px-4 py-1.5 rounded-full backdrop-blur-md">
                        <div class="flex items-center gap-2 border-r border-white/10 pr-4">
                            <i class="fa-regular fa-calendar text-xs text-indigo-300"></i>
                            <span class="text-xs font-medium tracking-wide"
                                x-text="date">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-regular fa-clock text-xs text-indigo-300"></i>
                            <span class="text-xs font-bold font-mono tracking-widest"
                                x-text="time">{{ date('H:i') }}</span>
                        </div>
                    </div>

                </div>

                <h2 class="text-3xl font-bold mb-2 tracking-tight">Halo, {{ Auth::user()->name ?? 'Administrator' }}! 👋
                </h2>
                <p class="text-indigo-200/80 max-w-lg text-sm leading-relaxed mb-6">
                    <strong class="text-white">{{ $pendingCount }}
                        permission</strong> that is awaiting your approval today.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.leaves.index') }}"
                        class="flex items-center gap-2 px-5 py-2.5 bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold rounded-xl transition shadow-lg shadow-violet-600/20 group">
                        <span>Review Requests</span>
                        <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('admin.reports.index') }}"
                        class="px-5 py-2.5 bg-white/5 hover:bg-white/10 text-white text-sm font-semibold rounded-xl transition backdrop-blur-sm border border-white/10">
                        Download Report
                    </a>
                </div>
            </div>

            <div
                class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-violet-600/20 to-transparent pointer-events-none">
            </div>
            <div class="absolute -bottom-24 -right-20 w-64 h-64 bg-indigo-500 rounded-full blur-[80px] opacity-40"></div>
        </div>

        <div
            class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm flex flex-col justify-between relative overflow-hidden group hover:border-violet-200 transition-all">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div
                        class="p-3 rounded-2xl bg-violet-50 text-violet-600 group-hover:bg-violet-600 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-calendar-check text-xl"></i>
                    </div>
                    <button class="text-slate-400 hover:text-violet-600"><i class="fa-solid fa-ellipsis"></i></button>
                </div>
                <p class="text-sm font-medium text-slate-500">Today's Attendance</p>
                <div class="flex items-end gap-2 mt-1">
                    <h3 class="text-4xl font-bold text-slate-800">{{ $attendancePercentage }}<span
                            class="text-2xl text-slate-400">%</span></h3>
                </div>
            </div>

            <div class="mt-4">
                <div class="flex justify-between text-xs font-medium text-slate-500 mb-2">
                    <span>On Track</span>
                    <span class="text-violet-600">{{ $trendText }} since yesterday</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div class="bg-violet-600 h-2 rounded-full" style="width: {{ $attendancePercentage }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-8">

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div
                    class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase">Total</p>
                        <p class="text-lg font-bold text-slate-800">{{ $totalEmployees }}</p>
                    </div>
                </div>
                <div
                    class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-600">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase">Late</p>
                        <p class="text-lg font-bold text-slate-800">{{ $lateCount }}</p>
                    </div>
                </div>
                <div
                    class="hidden md:flex bg-white p-4 rounded-2xl border border-slate-100 shadow-sm items-center gap-4 hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center text-pink-600">
                        <i class="fa-solid fa-plane-departure"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase">Cuti</p>
                        <p class="text-lg font-bold text-slate-800">{{ $onLeaveCount }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/60 overflow-hidden"
                x-data="{ filterType: 'all' }">
                <div
                    class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h3 class="font-bold text-lg text-slate-800">Live Monitoring</h3>
                        <p class="text-sm text-slate-400">Real-time clock-in activity</p>
                    </div>

                    <div class="flex p-1 bg-slate-100 rounded-xl">
                        <button @click="filterType = 'all'"
                            :class="filterType === 'all' ? 'bg-white text-slate-800 shadow-sm' :
                                'text-slate-500 hover:text-slate-700'"
                            class="px-4 py-1.5 text-xs font-bold rounded-lg transition-all">
                            All
                        </button>
                        <button @click="filterType = 'in'"
                            :class="filterType === 'in' ? 'bg-emerald-500 text-white shadow-sm' :
                                'text-slate-500 hover:text-slate-700'"
                            class="px-4 py-1.5 text-xs font-bold rounded-lg transition-all">
                            In
                        </button>
                        <button @click="filterType = 'out'"
                            :class="filterType === 'out' ? 'bg-red-500 text-white shadow-sm' :
                                'text-slate-500 hover:text-slate-700'"
                            class="px-4 py-1.5 text-xs font-bold rounded-lg transition-all">
                            Out
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                            <tr>
                                <th class="px-8 py-4">Employee</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Time</th>
                                <th class="px-6 py-4 text-right">Location</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach ($liveAttendance as $log)
                                <tr class="group hover:bg-slate-50 transition duration-150"
                                    x-show="filterType === 'all' || (filterType === 'out' && '{{ $log->clock_out_time }}') || (filterType === 'in')"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 transform scale-90"
                                    x-transition:enter-end="opacity-100 transform scale-100">

                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-4">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($log->user->name) }}&background=random&color=fff"
                                                class="w-10 h-10 rounded-full border border-slate-100 group-hover:border-violet-200 transition">
                                            <div>
                                                <p class="font-bold text-slate-700 group-hover:text-violet-700 transition">
                                                    {{ $log->user->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $log->user->position->name ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($log->status == 'late')
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Late
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Present
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-mono text-slate-600">
                                        <span x-show="filterType !== 'out'">
                                            <i class="fa-solid fa-arrow-right-to-bracket text-emerald-500 mr-1"></i>
                                            {{ $log->clock_in_time->format('H:i') }}
                                        </span>

                                        @if ($log->clock_out_time)
                                            <span x-show="filterType !== 'in'" class="ml-2">
                                                <i class="fa-solid fa-arrow-right-from-bracket text-red-500 mr-1"></i>
                                                {{ $log->clock_out_time->format('H:i') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right text-slate-500 text-xs">
                                        <i class="fa-solid fa-location-dot mr-1 text-slate-300"></i> GPS
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div x-show="$el.previousElementSibling.querySelectorAll('tr[x-show]:not([style*=\'display: none\'])').length === 0"
                        class="p-8 text-center text-slate-400 italic" style="display: none;">
                        No data found for this filter.
                    </div>
                </div>

                <div class="p-4 border-t border-slate-100 bg-slate-50/30 text-center">
                    <a href="{{ route('admin.attendances.index') }}"
                        class="text-xs font-bold text-violet-600 hover:text-violet-700 hover:underline transition">View
                        Full Log</a>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6">

            <!-- PENDING REQUESTS -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/60 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-lg text-slate-800">
                        Pending Requests
                        @if ($pendingCount > 0)
                            <span
                                class="ml-2 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-100 text-red-600 text-[10px] font-bold">{{ $pendingCount }}</span>
                        @endif
                    </h3>
                    <a href="{{ route('admin.leaves.index') }}" class="text-slate-400 hover:text-slate-600"><i
                            class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="space-y-4">
                    @forelse($pendingRequests as $req)
                        <div
                            class="p-4 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:shadow-md transition duration-200 group">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($req->user->name) }}&background=random&color=fff"
                                        class="w-8 h-8 rounded-full">
                                    <div>
                                        <p class="text-sm font-bold text-slate-700">{{ $req->user->name }}</p>
                                        <p class="text-[10px] text-slate-500 uppercase font-semibold tracking-wide">
                                            {{ $req->user->position->name ?? '-' }}</p>
                                    </div>
                                </div>
                                <span
                                    class="px-2 py-1 rounded-lg bg-purple-100 text-purple-700 text-[10px] font-bold capitalize">{{ $req->type }}</span>
                            </div>

                            <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                                <span><i class="fa-regular fa-calendar mr-1"></i> {{ $req->start_date->format('d M') }} -
                                    {{ $req->end_date->format('d M') }} ({{ $req->days_count }}d)</span>
                            </div>

                            <a href="{{ route('admin.leaves.show', $req->id) }}"
                                class="block w-full py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold text-center hover:bg-slate-800 transition shadow-lg shadow-slate-900/20">Review</a>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-sm italic">
                            No pending requests.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- RECENT ACTIVITY LOGS -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/60 p-6 flex-1">
                <h3 class="font-bold text-lg text-slate-800 mb-4">Recent Activities</h3>
                <div class="relative pl-4 border-l-2 border-slate-100 space-y-6">
                    @forelse($recentActivities as $act)
                        <div class="relative">
                            <div
                                class="absolute -left-[21px] top-1.5 w-3 h-3 bg-violet-500 rounded-full ring-4 ring-white">
                            </div>
                            <p class="text-sm font-medium text-slate-800">{{ $act->description }}</p>
                            <p class="text-xs text-slate-500">By {{ $act->user->name ?? 'System' }} •
                                {{ $act->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">No activity logs recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endsection
