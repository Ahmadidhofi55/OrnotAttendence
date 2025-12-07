@extends('layout.app')

@section('title', 'Create New Payroll')
@section('header_title', 'Auto-Generate Payroll')
@section('breadcrumb', 'Finance')

@section('content')

<div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-8 flex items-start gap-4">
    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
        <i class="fa-solid fa-robot text-xl"></i>
    </div>
    <div>
        <h4 class="font-bold text-blue-800">Automatic Calculation System</h4>
        <div class="text-sm text-blue-600 mt-1">
            You do not need to input salary amounts manually. The system will auto-fetch data from:
            <ul class="list-disc list-inside mt-2 text-xs font-semibold opacity-80 space-y-1">
                <li><strong>Basic Salary & Fixed Allowances:</strong> From Position Master Data.</li>
                <li><strong>Meal & Transport:</strong> Multiplied by the attendance days you input.</li>
                <li><strong>Individual Allowances:</strong> From Employee Settings.</li>
                <li><strong>Tax (PPh 21) & BPJS:</strong> Calculated automatically via TER regulation.</li>
            </ul>
        </div>
    </div>
</div>

<form action="{{ route('admin.payrolls.store') }}" method="POST" class="max-w-3xl mx-auto">
    @csrf

    <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-lg">
        <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
            <i class="fa-solid fa-calculator text-violet-600"></i> Period Configuration
        </h3>

        <div class="space-y-6">

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">
                    Select Employee <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <select name="user_id" required class="w-full pl-4 pr-10 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm appearance-none cursor-pointer">
                        <option value="">-- Search Employee --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">
                                {{ $emp->name }} — {{ $emp->position->name ?? 'No Position' }} ({{ $emp->nik }})
                            </option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">
                        Payroll Period (Month) <span class="text-red-500">*</span>
                    </label>
                    <input type="month" name="month" value="{{ date('Y-m') }}" required
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm font-bold text-slate-700">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">
                        Total Days Attended <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="total_days_attended" value="22" min="0" max="31" required
                               class="w-full pl-4 pr-12 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm font-bold text-slate-700">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Days</span>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-2">
                        * Used to calculate daily Meal & Transport allowances.
                    </p>
                </div>
            </div>

        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.payrolls.index') }}"
               class="px-6 py-3 rounded-xl bg-white border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition">
               Cancel
            </a>
            <button type="submit"
                    class="px-8 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-900/20 flex items-center gap-2">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Calculate & Save
            </button>
        </div>

    </div>
</form>

@endsection
