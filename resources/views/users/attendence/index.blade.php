@extends('layout.user')

@section('title', 'Attendance History | Employee Portal')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Attendance History</h1>
            <p class="text-sm text-slate-500">Track your daily check-in and check-out logs.</p>
        </div>
        </div>

    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Clock In</th>
                        <th class="px-6 py-4">Clock Out</th>
                        <th class="px-6 py-4">Work Time</th>
                        <th class="px-6 py-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($attendances as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-bold text-slate-700">
                            {{ $log->date->format('d M Y') }}
                            <span class="block text-[10px] font-normal text-slate-400 uppercase">{{ $log->date->format('l') }}</span>
                        </td>
                        <td class="px-6 py-4 text-green-600 font-mono">
                            {{ $log->clock_in_time ? $log->clock_in_time->format('H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-red-600 font-mono">
                            {{ $log->clock_out_time ? $log->clock_out_time->format('H:i') : '--:--' }}
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-xs">
                            {{ $log->work_duration }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($log->status == 'late')
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full border border-amber-200">Late</span>
                            @else
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full border border-green-200">Present</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">
                            No attendance records found yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100">
            {{ $attendances->links() }}
        </div>
    </div>

</div>

@endsection
