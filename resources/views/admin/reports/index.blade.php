@extends('layout.app')

@section('title', 'Reports & Analytics')
@section('header_title', 'Report Center')
@section('breadcrumb', 'System')

@section('content')

<div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm mb-8">
    <form action="{{ route('admin.reports.index') }}" method="GET">

        <div class="flex flex-col md:flex-row gap-8">

            <div class="w-full md:w-1/3 space-y-4">
                <h3 class="font-bold text-slate-800 flex items-center gap-2 mb-4">
                    <i class="fa-solid fa-folder-open text-violet-600"></i> Report Category
                </h3>

                <div class="space-y-3">
                    <label class="relative flex items-center p-4 rounded-xl border-2 cursor-pointer transition-all {{ $category == 'attendance' ? 'border-violet-500 bg-violet-50' : 'border-slate-100 hover:border-slate-200' }}">
                        <input type="radio" name="category" value="attendance" class="peer sr-only" {{ $category == 'attendance' ? 'checked' : '' }} onchange="this.form.submit()">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-violet-600 shadow-sm mr-4">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-700">Attendance Report</span>
                            <span class="text-xs text-slate-500">Summary of presence, late & overtime.</span>
                        </div>
                        <div class="absolute right-4 text-violet-600 {{ $category == 'attendance' ? 'block' : 'hidden' }}">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 rounded-xl border-2 cursor-pointer transition-all {{ $category == 'payroll' ? 'border-emerald-500 bg-emerald-50' : 'border-slate-100 hover:border-slate-200' }}">
                        <input type="radio" name="category" value="payroll" class="peer sr-only" {{ $category == 'payroll' ? 'checked' : '' }} onchange="this.form.submit()">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-emerald-600 shadow-sm mr-4">
                            <i class="fa-solid fa-money-check-dollar"></i>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-700">Payroll Report</span>
                            <span class="text-xs text-slate-500">Summary of net salary, tax & allowances.</span>
                        </div>
                        <div class="absolute right-4 text-emerald-600 {{ $category == 'payroll' ? 'block' : 'hidden' }}">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 rounded-xl border-2 cursor-pointer transition-all {{ $category == 'employees' ? 'border-blue-500 bg-blue-50' : 'border-slate-100 hover:border-slate-200' }}">
                        <input type="radio" name="category" value="employees" class="peer sr-only" {{ $category == 'employees' ? 'checked' : '' }} onchange="this.form.submit()">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-blue-600 shadow-sm mr-4">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-700">Employee Data</span>
                            <span class="text-xs text-slate-500">List of active personnel & positions.</span>
                        </div>
                        <div class="absolute right-4 text-blue-600 {{ $category == 'employees' ? 'block' : 'hidden' }}">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </label>
                </div>
            </div>

            <div class="w-full md:w-2/3 flex flex-col justify-between">

                <div>
                    <h3 class="font-bold text-slate-800 flex items-center gap-2 mb-4">
                        <i class="fa-solid fa-calendar-days text-violet-600"></i> Time Period
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Start Date</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">End Date</label>
                            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm font-bold text-slate-700">
                        </div>
                    </div>
                    <div class="mt-4 text-right">
                        <button type="submit" class="px-5 py-2 bg-slate-800 text-white text-xs font-bold rounded-lg hover:bg-slate-700 transition">
                            <i class="fa-solid fa-filter mr-1"></i> Apply Filter
                        </button>
                    </div>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 mt-6 md:mt-0">
                    <h4 class="text-sm font-bold text-slate-700 mb-3">Export Selected Data</h4>
                    <p class="text-xs text-slate-500 mb-4">Data will be downloaded based on the category and date range selected above.</p>

                    <div class="flex gap-3">
                        <button type="submit" formaction="{{ route('admin.reports.generate') }}" name="type" value="excel" class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl bg-green-600 text-white font-bold text-sm hover:bg-green-700 transition shadow-lg shadow-green-600/20">
                            <i class="fa-solid fa-file-excel"></i> Download Excel
                        </button>
                        <button type="submit" formaction="{{ route('admin.reports.generate') }}" name="type" value="pdf" class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl bg-red-600 text-white font-bold text-sm hover:bg-red-700 transition shadow-lg shadow-red-600/20">
                            <i class="fa-solid fa-file-pdf"></i> Download PDF
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <h3 class="font-bold text-lg text-slate-800">Data Preview</h3>
        <span class="text-xs font-bold text-slate-400 uppercase">Showing Last 10 Records</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                <tr>
                    @if($category == 'attendance')
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Clock In</th>
                        <th class="px-6 py-4">Clock Out</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    @elseif($category == 'payroll')
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Period</th>
                        <th class="px-6 py-4 text-right">Basic Salary</th>
                        <th class="px-6 py-4 text-right">Net Salary</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    @else
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">NIK</th>
                        <th class="px-6 py-4">Position</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4 text-center">Account Status</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($data as $item)
                <tr class="hover:bg-slate-50 transition">

                    @if($category == 'attendance')
                        <td class="px-6 py-4 font-bold text-slate-700">{{ $item->user->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $item->date->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-green-600 font-mono">{{ $item->clock_in_time ? $item->clock_in_time->format('H:i') : '-' }}</td>
                        <td class="px-6 py-4 text-red-600 font-mono">{{ $item->clock_out_time ? $item->clock_out_time->format('H:i') : '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded text-[10px] font-bold {{ $item->status == 'late' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ strtoupper($item->status) }}
                            </span>
                        </td>

                    @elseif($category == 'payroll')
                        <td class="px-6 py-4 font-bold text-slate-700">{{ $item->user->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($item->month)->format('F Y') }}</td>
                        <td class="px-6 py-4 text-right text-slate-500">Rp {{ number_format($item->basic_salary, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($item->net_salary, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded text-[10px] font-bold {{ $item->is_paid ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $item->is_paid ? 'PAID' : 'UNPAID' }}
                            </span>
                        </td>

                    @else
                        <td class="px-6 py-4 font-bold text-slate-700">{{ $item->name }}</td>
                        <td class="px-6 py-4 font-mono text-slate-500">{{ $item->nik }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $item->position->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $item->email }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded text-[10px] font-bold {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $item->is_active ? 'ACTIVE' : 'INACTIVE' }}
                            </span>
                        </td>
                    @endif

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-400 italic">
                        No data found for this period.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
