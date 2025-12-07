@extends('layout.user')

@section('title', 'My Leave Requests')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">My Requests</h1>
            <p class="text-sm text-slate-500">Track your leave, sick, and permit applications.</p>
        </div>

        </div>

    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Dates</th>
                        <th class="px-6 py-4">Duration</th>
                        <th class="px-6 py-4">Reason</th>
                        <th class="px-6 py-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($requests as $req)
                    <tr class="hover:bg-slate-50 transition group">

                        <td class="px-6 py-4 align-top">
                            @if($req->type == 'cuti')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-purple-100 text-purple-700">
                                    <i class="fa-solid fa-suitcase"></i> Annual
                                </span>
                            @elseif($req->type == 'sakit')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-red-100 text-red-700">
                                    <i class="fa-solid fa-notes-medical"></i> Sick
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-orange-100 text-orange-700">
                                    <i class="fa-solid fa-clipboard-user"></i> Permit
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 align-top">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-700">{{ $req->start_date->format('d M Y') }}</span>
                                <span class="text-xs text-slate-400">until</span>
                                <span class="font-bold text-slate-700">{{ $req->end_date->format('d M Y') }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4 align-top">
                            <span class="font-mono font-bold text-slate-600">{{ $req->days_count }} Days</span>
                        </td>

                        <td class="px-6 py-4 align-top max-w-xs">
                            <p class="text-slate-600 truncate group-hover:whitespace-normal transition-all">{{ $req->reason }}</p>
                            @if($req->attachment)
                                <a href="{{ asset('storage/'.$req->attachment) }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] text-violet-600 font-bold mt-1 hover:underline">
                                    <i class="fa-solid fa-paperclip"></i> Attachment
                                </a>
                            @endif
                        </td>

                        <td class="px-6 py-4 align-top text-right">
                            @if($req->status == 'approved')
                                <div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full border border-green-200">
                                        <i class="fa-solid fa-check"></i> Approved
                                    </span>
                                    <p class="text-[10px] text-slate-400 mt-1">by {{ $req->approver->name ?? 'HR' }}</p>
                                </div>
                            @elseif($req->status == 'rejected')
                                <div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-100 text-red-700 text-[10px] font-bold rounded-full border border-red-200">
                                        <i class="fa-solid fa-xmark"></i> Rejected
                                    </span>
                                    @if($req->rejection_reason)
                                        <p class="text-[10px] text-red-500 mt-1 italic">"{{ $req->rejection_reason }}"</p>
                                    @endif
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded-full border border-yellow-200">
                                    <i class="fa-solid fa-clock"></i> Pending
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-300">
                                <i class="fa-regular fa-folder-open text-2xl"></i>
                            </div>
                            <p>You haven't submitted any requests yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100">
            {{ $requests->links() }}
        </div>
    </div>

</div>

@endsection
