@extends('layout.app')

@section('title', 'Attendance Details')
@section('header_title', 'Attendance Details')
@section('breadcrumb', 'Log Details')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.attendances.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
            <i class="fa-solid fa-arrow-left"></i> Back to Log
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-slate-800 to-slate-900"></div>

                <div class="relative inline-block mt-8 mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($attendance->user->name) }}&background=fff&color=1e293b&size=128&bold=true"
                         class="w-24 h-24 rounded-full border-4 border-white shadow-lg object-cover mx-auto relative z-10">
                </div>

                <h2 class="text-xl font-bold text-slate-800">{{ $attendance->user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $attendance->user->position->name ?? 'No Position' }}</p>

                <div class="mt-6 pt-6 border-t border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Attendance Date</p>
                    <div class="flex items-center justify-center gap-2 text-slate-700 bg-slate-50 py-2 rounded-xl border border-slate-100">
                        <i class="fa-regular fa-calendar"></i>
                        <span class="font-bold">{{ $attendance->date->format('l, d F Y') }}</span>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Status</p>
                    @if($attendance->status == 'late')
                        <span class="inline-block w-full py-2 rounded-xl bg-amber-100 text-amber-700 font-bold text-sm border border-amber-200">
                            Late Arrival
                        </span>
                    @else
                        <span class="inline-block w-full py-2 rounded-xl bg-blue-100 text-blue-700 font-bold text-sm border border-blue-200">
                            On Time
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-timeline text-violet-600"></i> Timeline Activity
                </h3>

                <div class="relative pl-8 border-l-2 border-slate-100 space-y-8">

                    <div class="relative">
                        <div class="absolute -left-[41px] top-0 w-10 h-10 rounded-full bg-green-50 border-4 border-white shadow-sm flex items-center justify-center text-green-600">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">Clock In</p>
                            <p class="text-xl font-bold text-slate-800 mb-2">
                                {{ \Carbon\Carbon::parse($attendance->clock_in_time)->format('H:i:s') }}
                            </p>

                            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-slate-500 mb-1">Location Coordinates</p>
                                    <p class="text-xs font-mono font-bold text-slate-700">
                                        {{ $attendance->clock_in_lat }}, {{ $attendance->clock_in_lng }}
                                    </p>
                                </div>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $attendance->clock_in_lat }},{{ $attendance->clock_in_lng }}"
                                   target="_blank"
                                   class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-blue-600 hover:text-blue-700 hover:border-blue-300 transition">
                                    <i class="fa-solid fa-map-location-dot mr-1"></i> View Map
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute -left-[41px] top-0 w-10 h-10 rounded-full bg-red-50 border-4 border-white shadow-sm flex items-center justify-center text-red-600">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">Clock Out</p>

                            @if($attendance->clock_out_time)
                                <p class="text-xl font-bold text-slate-800 mb-2">
                                    {{ \Carbon\Carbon::parse($attendance->clock_out_time)->format('H:i:s') }}
                                </p>
                                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 flex justify-between items-center">
                                    <div>
                                        <p class="text-xs text-slate-500 mb-1">Location Coordinates</p>
                                        <p class="text-xs font-mono font-bold text-slate-700">
                                            {{ $attendance->clock_out_lat }}, {{ $attendance->clock_out_lng }}
                                        </p>
                                    </div>
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $attendance->clock_out_lat }},{{ $attendance->clock_out_lng }}"
                                       target="_blank"
                                       class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-blue-600 hover:text-blue-700 hover:border-blue-300 transition">
                                        <i class="fa-solid fa-map-location-dot mr-1"></i> View Map
                                    </a>
                                </div>
                            @else
                                <p class="text-lg font-bold text-slate-400 italic">Not yet clocked out</p>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            @if($attendance->clock_out_time)
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-[2rem] p-6 border border-slate-200/60 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Total Work Hours</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $attendance->work_duration }}</p>
                </div>
                <div class="bg-white rounded-[2rem] p-6 border border-slate-200/60 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Overtime</p>
                    @php
                        $start = \Carbon\Carbon::parse($attendance->clock_in_time);
                        $end = \Carbon\Carbon::parse($attendance->clock_out_time);
                        $hours = $start->diffInHours($end);
                        $overtime = $hours > 9 ? $hours - 9 : 0;
                    @endphp
                    <p class="text-2xl font-bold {{ $overtime > 0 ? 'text-green-600' : 'text-slate-800' }}">
                        {{ $overtime }} Hours
                    </p>
                </div>
            </div>
            @endif

        </div>

    </div>

@endsection
