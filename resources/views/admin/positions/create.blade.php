@extends('layout.app')

@section('title', 'Position Create')
@section('header_title', 'New Position Create')
@section('breadcrumb', 'Create Position')

@section('content')

<form action="{{ route('admin.positions.store') }}" method="POST">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                <i class="fa-solid fa-briefcase text-violet-600"></i> Position Information
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Position Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Senior Backend Developer" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Division <span class="text-red-500">*</span></label>
                    <select name="division_id" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}">{{ $div->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                <i class="fa-solid fa-money-bill-wave text-emerald-600"></i>Salary Components (Rupiah)
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Basic Salary (Monthly)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                        <input type="number" name="basic_salary" value="0" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-sm font-mono font-bold text-slate-700">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Position Allowance (Monthly)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                        <input type="number" name="position_allowance" value="0" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-sm font-mono font-bold text-slate-700">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2">Uang Makan (Day)</label>
                        <input type="number" name="daily_meal_allowance" value="0" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2">Daily Transportation Allowance</label>
                        <input type="number" name="daily_transportation_allowance" value="0" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-mono">
                    </div>
                </div>
                <p class="text-[10px] text-slate-400 italic">* Enter numbers only without dots/commas.</p>
            </div>
        </div>

    </div>

    <div class="mt-8 flex justify-end gap-4">
        <a href="{{ route('admin.positions.index') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-200 text-slate-600 font-bold hover:bg-slate-50">Cancel</a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 shadow-lg">Save</button>
    </div>

</form>
@endsection
