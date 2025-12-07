@extends('layout.app')
@section('title', 'Submit Request')
@section('header_title', 'Submit Leave Request')
@section('breadcrumb', 'Input Data')

@section('content')
 @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Oops! There is an input problem:</strong>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
<form action="{{ route('admin.leaves.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
    @csrf
    
    <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm space-y-6">
        
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Employee <span class="text-red-500">*</span></label>
            <select name="user_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ $emp->id == auth()->id() ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Leave Type <span class="text-red-500">*</span></label>
                <select name="type" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
                    <option value="cuti">Annual Leave (Cuti Tahunan)</option>
                    <option value="izin">Sick Leave (Sakit)</option>
                    <option value="sakit">Permit (Izin)</option>
                    <option value="Tidak Dibayar">Unpaid Leave</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Attachment (Optional)</label>
                <input type="file" name="attachment" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                <p class="text-[10px] text-slate-400 mt-1">For sick leave certificate, etc.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ start: '', end: '' }">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Start Date <span class="text-red-500">*</span></label>
                <input type="date" name="start_date" x-model="start" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">End Date <span class="text-red-500">*</span></label>
                <input type="date" name="end_date" x-model="end" :min="start" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Reason <span class="text-red-500">*</span></label>
            <textarea name="reason" rows="3" required placeholder="Explain why you need this leave..." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm"></textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.leaves.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-8 py-2.5 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 shadow-lg">Submit Request</button>
        </div>
    </div>
</form>
@endsection