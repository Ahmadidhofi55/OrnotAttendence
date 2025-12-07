@extends('layout.app')
@section('title', 'Edit Allowance')
@section('header_title', 'Edit Component')
@section('breadcrumb', 'Update')

@section('content')
<form action="{{ route('admin.allowances.update', $allowance->id) }}" method="POST" class="max-w-2xl">
    @csrf @method('PUT')
    <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm space-y-6">

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Component Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $allowance->name) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Type <span class="text-red-500">*</span></label>
            <div class="grid grid-cols-2 gap-4">
                <label class="relative cursor-pointer">
                    <input type="radio" name="type" value="allowance" class="peer sr-only" {{ $allowance->type == 'allowance' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border-2 border-slate-100 bg-white hover:bg-slate-50 peer-checked:border-green-500 peer-checked:bg-green-50 transition text-center">
                        <div class="text-green-600 mb-1"><i class="fa-solid fa-circle-plus text-2xl"></i></div>
                        <span class="text-sm font-bold text-slate-700">Allowance</span>
                        <p class="text-[10px] text-slate-400">Increases Salary</p>
                    </div>
                </label>

                <label class="relative cursor-pointer">
                    <input type="radio" name="type" value="deduction" class="peer sr-only" {{ $allowance->type == 'deduction' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border-2 border-slate-100 bg-white hover:bg-slate-50 peer-checked:border-red-500 peer-checked:bg-red-50 transition text-center">
                        <div class="text-red-600 mb-1"><i class="fa-solid fa-circle-minus text-2xl"></i></div>
                        <span class="text-sm font-bold text-slate-700">Deduction</span>
                        <p class="text-[10px] text-slate-400">Decreases Salary</p>
                    </div>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.allowances.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-8 py-2.5 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 shadow-lg">Update Component</button>
        </div>
    </div>
</form>
@endsection
