@extends('layout.app')

@section('title', 'Request Details')
@section('header_title', 'Request Details')
@section('breadcrumb', 'Approval Center')

@section('content')

    <div x-data="{ rejectModalOpen: false }" >

        <div class="mb-6">
            <a href="{{ route('admin.leaves.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="{ approveModalOpen: false }">

            <div class="space-y-6">
                <div class="bg-white rounded-[2rem] p-6 border border-slate-200/60 shadow-sm text-center">
                    <div class="relative inline-block mt-4 mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($leave->user->name) }}&background=random&color=fff&size=128"
                            class="w-24 h-24 rounded-full border-4 border-slate-50 shadow-md">
                    </div>
                    <h2 class="text-xl font-bold text-slate-800">{{ $leave->user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $leave->user->position->name ?? '-' }}</p>

                    <div class="mt-6 border-t border-slate-100 pt-4">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-2">Leave Balance</p>
                        <div class="flex justify-center items-end gap-1">
                            <span class="text-3xl font-bold text-slate-800">{{ $leave->user->leave_balance }}</span>
                            <span class="text-sm text-slate-500 mb-1">days left</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm relative">

                    <div class="absolute top-8 right-8">
                        @if ($leave->status == 'approved')
                            <span
                                class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-xs font-bold border border-green-200 shadow-sm">Approved</span>
                        @elseif($leave->status == 'rejected')
                            <span
                                class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-xs font-bold border border-red-200 shadow-sm">Rejected</span>
                        @else
                            <span
                                class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-xs font-bold border border-yellow-200 shadow-sm">Pending
                                Review</span>
                        @endif
                    </div>

                    <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <i class="fa-regular fa-file-lines text-violet-600"></i> Application Details
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">Leave Type</p>
                            <p class="text-sm font-semibold text-slate-700 capitalize">{{ ucfirst($leave->type) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">Total Duration</p>
                            <p class="text-sm font-semibold text-slate-700">{{ $leave->days_count }} Days (Working Days)</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">Start Date</p>
                            <p class="text-sm font-semibold text-slate-700">{{ $leave->start_date->format('l, d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">End Date</p>
                            <p class="text-sm font-semibold text-slate-700">{{ $leave->end_date->format('l, d F Y') }}</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 mb-6">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-2">Reason</p>
                        <p class="text-sm text-slate-600 leading-relaxed italic">"{{ $leave->reason }}"</p>
                    </div>

                    @if ($leave->attachment)
                        <div class="mb-6">
                            <p class="text-xs font-bold text-slate-400 uppercase mb-2">Attachment</p>
                            <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-xs font-bold text-violet-600 hover:bg-violet-50 transition">
                                <i class="fa-solid fa-paperclip"></i> View Document
                            </a>
                        </div>
                    @endif

                    @if ($leave->status == 'pending')
                        <div class="flex gap-4 pt-6 border-t border-slate-100">
                            <button @click="rejectModalOpen = true"
                                class="flex-1 py-3 rounded-xl border border-red-200 text-red-600 font-bold text-sm hover:bg-red-50 transition">
                                <i class="fas fa-x"></i> Reject
                            </button>

                            <button @click="approveModalOpen = true" type="button"
                                class="w-full py-3 rounded-xl bg-green-500 text-white font-bold text-sm hover:bg-slate-800 shadow-lg transition">
                                 Appove
                            </button>
                        </div>
                    @endif

                    <div x-show="approveModalOpen" style="display: none;" class="relative z-[999]"
                        aria-labelledby="modal-title" role="dialog" aria-modal="true">

                        <div x-show="approveModalOpen" x-transition.opacity
                            class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

                        <div class="fixed inset-0 z-10 overflow-y-auto">
                            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">

                                <div x-show="approveModalOpen" @click.outside="approveModalOpen = false"
                                    x-transition:enter="ease-out duration-300"
                                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                    x-transition:leave="ease-in duration-200"
                                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start">

                                            <div
                                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                                <i class="fa-solid fa-check text-green-600 text-lg"></i>
                                            </div>

                                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                                <h3 class="text-base font-bold leading-6 text-slate-900" id="modal-title">
                                                    Approve
                                                    Request?</h3>
                                                <div class="mt-2">
                                                    <p class="text-sm text-slate-500">
                                                        Are you sure you want to approve this request?
                                                        <br>
                                                        The employee's <strong>leave balance will be deducted</strong>
                                                        automatically.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">

                                        <form action="{{ route('admin.leaves.status', $leave->id) }}" method="POST"
                                            class="w-full sm:w-auto">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="approved">

                                            <button type="submit"
                                                class="inline-flex w-full justify-center rounded-xl bg-green-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-green-500 sm:w-auto transition-all hover:shadow-lg hover:shadow-green-500/30">
                                                Yes, Approve
                                            </button>
                                        </form>

                                        <button type="button" @click="approveModalOpen = false"
                                            class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-all">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($leave->status == 'rejected')
                        <div class="bg-red-50 p-4 rounded-xl border border-red-100 mt-4">
                            <p class="text-xs font-bold text-red-500 uppercase mb-1">Rejection Reason:</p>
                            <p class="text-sm text-red-700">{{ $leave->rejection_reason }}</p>
                        </div>
                    @endif

                </div>
            </div>

        </div>

        <div x-show="rejectModalOpen" style="display: none;" class="relative z-[999]" role="dialog" aria-modal="true">
            <div x-show="rejectModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm">
            </div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="rejectModalOpen" @click.outside="rejectModalOpen = false"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                        <form action="{{ route('admin.leaves.status', $leave->id) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="rejected">

                            <div class="bg-white px-4 pb-4 pt-5 sm:p-6">
                                <h3 class="text-lg font-bold text-slate-900 mb-4">Reject Request</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Reason for
                                            Rejection</label>
                                        <textarea name="rejection_reason" required rows="3"
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 text-sm"
                                            placeholder="e.g. Workload is high..."></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto">Confirm
                                    Reject</button>
                                <button type="button" @click="rejectModalOpen = false"
                                    class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Cancel</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
