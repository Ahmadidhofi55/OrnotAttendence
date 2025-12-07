@extends('layout.app')
@section('title', 'Edit Holiday')
@section('header_title', 'Edit Holiday')
@section('breadcrumb', 'Update Data')

@section('content')
<form action="{{ route('admin.holidays.update', $holiday->id) }}" method="POST" class="max-w-2xl">
    @csrf @method('PUT')
    <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm space-y-4">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Holiday Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $holiday->title) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Date <span class="text-red-500">*</span></label>
                <input type="date" name="holiday_date" value="{{ old('holiday_date', $holiday->holiday_date) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">{{ old('description', $holiday->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.holidays.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-8 py-2.5 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 shadow-lg">Update</button>
        </div>
    </div>
</form>
@endsection