@extends('layout.app')

@section('title', 'Payroll Data')
@section('header_title', 'Payroll Management')
@section('breadcrumb', 'Finance')

@section('content')

<div x-data="{ deleteModalOpen: false, deleteAction: '' }">

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
        <form method="GET" action="{{ route('admin.payrolls.index') }}" class="relative w-full md:w-64">
            <input type="month" name="month" value="{{ request('month', date('Y-m')) }}" onchange="this.form.submit()"
                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 shadow-sm font-bold text-slate-600">
        </form>

        <a href="{{ route('admin.payrolls.create') }}" class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-violet-600/20 flex items-center gap-2">
            <i class="fa-solid fa-calculator"></i> Generate Payroll
        </a>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Period</th>
                        <th class="px-6 py-4 text-right">Basic Salary</th>
                        <th class="px-6 py-4 text-right">Net Salary</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($payrolls as $payroll)
                    <tr class="group hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                    {{ substr($payroll->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700">{{ $payroll->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $payroll->user->position->name ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono text-slate-600">
                            {{ \Carbon\Carbon::parse($payroll->month)->format('F Y') }}
                        </td>
                        <td class="px-6 py-4 text-right text-slate-500">
                            Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-emerald-600">
                            Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($payroll->is_paid)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-bold border border-green-200">PAID</span>
                            @else
                                <span class="bg-slate-100 text-slate-500 px-2 py-1 rounded text-[10px] font-bold border border-slate-200">UNPAID</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.payrolls.show', $payroll->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition" title="View Payslip">
                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                </a>
                                <button @click="deleteModalOpen = true; deleteAction = '{{ route('admin.payrolls.destroy', $payroll->id) }}'"
                                        class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $payrolls->links() }}
        </div>
    </div>

    <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" role="dialog" aria-modal="true">
        <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-slate-900">Delete Payroll?</h3>
                                <div class="mt-2"><p class="text-sm text-slate-500">Are you sure? This action cannot be undone.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <form :action="deleteAction" method="POST" class="w-full sm:w-auto">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">Yes, Delete</button>
                        </form>
                        <button type="button" @click="deleteModalOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
