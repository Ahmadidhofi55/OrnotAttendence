@extends('layout.app')

@section('title', 'Generate QR')
@section('header_title', 'Generate Secure QR')
@section('breadcrumb', 'Security')

@section('content')
<form action="{{ route('admin.qr-tokens.store') }}" method="POST" class="max-w-xl mx-auto">
    @csrf

    <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-lg space-y-6">
        <div class="text-center mb-4">
            <div class="w-12 h-12 bg-slate-900 text-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                <i class="fa-solid fa-qrcode text-xl"></i>
            </div>
            <h3 class="font-bold text-slate-800">New Access Token</h3>
            <p class="text-sm text-slate-500">Generate a temporary QR code for employee authentication.</p>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Select Employee</label>
            <select name="user_id" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
                <option value="">-- Choose Employee --</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->nik }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Validity Duration</label>
            <select name="validity_minutes" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
                <option value="5">5 Minutes</option>
                <option value="15">15 Minutes</option>
                <option value="30">30 Minutes</option>
                <option value="60">1 Hour</option>
            </select>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full py-3 rounded-xl bg-violet-600 text-white font-bold hover:bg-violet-700 transition shadow-lg shadow-violet-600/20">
                Generate Code
            </button>
        </div>
    </div>
</form>
@endsection
