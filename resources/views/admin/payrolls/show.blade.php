@extends('layout.app')

@section('title', 'Payslip Details')
@section('header_title', 'Payslip Details')
@section('breadcrumb', 'Transaction')

@section('content')

<div x-data="{ payModalOpen: false }">

    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('admin.payrolls.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
        <button onclick="window.print()" class="text-sm font-bold text-violet-600 hover:underline">
            <i class="fa-solid fa-print"></i> Print Payslip
        </button>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-lg overflow-hidden max-w-4xl mx-auto">

        <div class="bg-slate-900 text-white p-8 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold tracking-wide">PAYSLIP</h1>
                <p class="text-slate-400 text-sm uppercase tracking-wider">Period: {{ \Carbon\Carbon::parse($payroll->month)->format('F Y') }}</p>
            </div>
            <div class="text-right">
                <h2 class="text-lg font-bold">OrnotAttendence</h2>
                <p class="text-xs text-slate-400">Payroll ID: #{{ str_pad($payroll->id, 6, '0', STR_PAD_LEFT) }}</p>
                <div class="mt-2">
                    @if($payroll->is_paid)
                        <span class="bg-green-500 text-white px-3 py-1 rounded text-xs font-bold border border-white/20">PAID</span>
                    @else
                        <span class="bg-red-500 text-white px-3 py-1 rounded text-xs font-bold border border-white/20">UNPAID</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-8 border-b border-slate-100 bg-slate-50/50">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Employee Name</p>
                    <p class="text-sm font-bold text-slate-800">{{ $payroll->user->name }}</p>
                    <p class="text-xs text-slate-500">{{ $payroll->user->nik }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Position / Division</p>
                    <p class="text-sm font-bold text-slate-800">{{ $payroll->user->position->name ?? '-' }}</p>
                    <p class="text-xs text-slate-500">{{ $payroll->user->position->division->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Days Attended</p>
                    <p class="text-sm font-bold text-slate-800">{{ $payroll->total_days_attended }} Days</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Payment Date</p>
                    <p class="text-sm font-bold text-slate-800">
                        {{ $payroll->paid_at ? $payroll->paid_at->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-12">

            <div>
                <h3 class="font-bold text-slate-800 mb-4 border-b border-slate-200 pb-2 uppercase text-xs tracking-wider">Earnings</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Basic Salary</span>
                        <span class="font-mono text-slate-700">Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Allowances (Total)</span>
                        <span class="font-mono text-slate-700">Rp {{ number_format($payroll->total_allowance, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-slate-100 font-bold">
                        <span class="text-slate-800">Gross Income</span>
                        <span class="font-mono text-emerald-600">Rp {{ number_format($payroll->basic_salary + $payroll->total_allowance, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-slate-800 mb-4 border-b border-slate-200 pb-2 uppercase text-xs tracking-wider">Deductions</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">BPJS Ketenagakerjaan</span>
                        <span class="font-mono text-red-600">- Rp {{ number_format($payroll->bpjs_tk_employee, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">BPJS Kesehatan</span>
                        <span class="font-mono text-red-600">- Rp {{ number_format($payroll->bpjs_kes_employee, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tax (PPh 21)</span>
                        <span class="font-mono text-red-600">- Rp {{ number_format($payroll->pph21, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-slate-100 font-bold">
                        <span class="text-slate-800">Total Deductions</span>
                        <span class="font-mono text-red-600">- Rp {{ number_format($payroll->bpjs_tk_employee + $payroll->bpjs_kes_employee + $payroll->pph21, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="bg-emerald-50 p-8 flex justify-between items-center border-t border-emerald-100">
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Take Home Pay</p>
                <p class="text-xs text-emerald-500">Net Salary received by employee</p>
            </div>
            <div class="text-3xl font-bold text-emerald-700 font-mono">
                Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}
            </div>
        </div>

        @if(!$payroll->is_paid)
        <div class="p-4 bg-slate-50 border-t border-slate-200 text-center">
            <button @click="payModalOpen = true" class="px-8 py-3 rounded-xl bg-slate-900 text-white font-bold shadow-lg hover:bg-slate-800 transition">
                Mark as Paid
            </button>
        </div>
        @endif

    </div>

    <div x-show="payModalOpen" style="display: none;" class="relative z-[999]" role="dialog" aria-modal="true">
        <div x-show="payModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="payModalOpen" @click.outside="payModalOpen = false" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-check text-green-600 text-lg"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-slate-900">Confirm Payment?</h3>
                                <div class="mt-2"><p class="text-sm text-slate-500">This will mark the salary as PAID and record the transaction time.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <form action="{{ route('admin.payrolls.pay', $payroll->id) }}" method="POST" class="w-full sm:w-auto">
                            @csrf @method('PUT')
                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-green-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-green-500 sm:w-auto">Yes, Confirm Paid</button>
                        </form>
                        <button type="button" @click="payModalOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
