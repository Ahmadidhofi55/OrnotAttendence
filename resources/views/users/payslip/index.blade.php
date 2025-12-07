@extends('layout.user')

@section('title', 'My Payslips')

@section('content')

    <div class="max-w-5xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">My Payslips</h1>
                <p class="text-sm text-slate-500">View and download your monthly salary slips.</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Period</th>
                            <th class="px-6 py-4">Date Paid</th>
                            <th class="px-6 py-4">Take Home Pay</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($payrolls as $slip)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-bold text-slate-700">
                                    {{ \Carbon\Carbon::parse($slip->month)->format('F Y') }}
                                </td>
                                <td class="px-6 py-4 text-slate-500 text-xs">
                                    {{ $slip->paid_at ? $slip->paid_at->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-emerald-600">
                                    Rp {{ number_format($slip->net_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($slip->is_paid)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full border border-emerald-200">
                                            <i class="fa-solid fa-check-circle"></i> Paid
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-full border border-slate-200">
                                            <i class="fa-solid fa-hourglass"></i> Unpaid
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('user.payslip.show', $slip->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">
                                    No payroll records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-100">
                {{ $payrolls->links() }}
            </div>
        </div>

    </div>

@endsection
