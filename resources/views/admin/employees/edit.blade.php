@extends('layout.app')

@section('title', 'Edit Employe | OrnotAttendance')
@section('header_title', 'Edit Employee Data')
@section('breadcrumb', 'Edit Employee Data')

@section('content')

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
        <strong class="font-bold">Failed to Save!</strong>
        <ul class="mt-2 list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.employees.update', $employee->id) }}" method="POST">
    @csrf
    @method('PUT') <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <div class="flex justify-between items-center mb-6 border-b border-slate-100 pb-4">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-user-pen text-violet-600"></i> Account & Login
                </h3>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-500">Account Status:</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $employee->is_active ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-violet-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-violet-600"></div>
                    </label>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">FullName</label>
                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Role</label>
                        <select name="role" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                            <option value="user" {{ $employee->role == 'user' ? 'selected' : '' }}>Employee (User)</option>
                            <option value="admin" {{ $employee->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>
                </div>

                <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-100">
                    <label class="block text-xs font-bold text-yellow-700 uppercase mb-2">Change Password (Opsional)</label>
                    <input type="password" name="password" placeholder="Leave blank if you don't want to change" class="w-full px-4 py-3 rounded-xl bg-white border border-yellow-200 focus:outline-none focus:ring-2 focus:ring-yellow-500/20 transition text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                <i class="fa-solid fa-briefcase text-violet-600"></i> Employment Data
            </h3>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">NIK (cannot changed)</label>
                        <input type="text" name="nik" value="{{ old('nik', $employee->nik) }}" readonly required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Join Date</label>
                        <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Position </label>
                    <select name="position_id" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        <option value="">-- Select Position --</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ $employee->position_id == $pos->id ? 'selected' : '' }}>
                                {{ $pos->name }} ({{ $pos->division->name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Office Location</label>
                    <select name="office_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        <option value="">-- Select Office --</option>
                        @if(isset($offices))
                            @foreach($offices as $office)
                                <option value="{{ $office->id }}" {{ $employee->office_id == $office->id ? 'selected' : '' }}>
                                    {{ $office->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                <i class="fa-solid fa-address-card text-violet-600"></i> Profile & Contact
            </h3>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Place of Birth</label>
                        <input type="text" name="birth_place" value="{{ old('birth_place', $employee->birth_place) }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Date of Birth</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $employee->birth_date) }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Emergency Contact</label>
                        <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $employee->emergency_contact) }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Full Address</label>
                    <textarea name="address" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">{{ old('address', $employee->address) }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                <i class="fa-solid fa-money-check-dollar text-violet-600"></i> Payroll & Bank
            </h3>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Status PTKP</label>
                        <select name="status_ptkp" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                            <option value="TK/0" {{ $employee->status_ptkp == 'TK/0' ? 'selected' : '' }}>TK/0 (Single)</option>
                            <option value="K/0" {{ $employee->status_ptkp == 'K/0' ? 'selected' : '' }}>K/0 (Married)</option>
                            <option value="K/1" {{ $employee->status_ptkp == 'K/1' ? 'selected' : '' }}>K/1 (Child 1)</option>
                            <option value="K/2" {{ $employee->status_ptkp == 'K/2' ? 'selected' : '' }}>K/2 (Child 2)</option>
                            <option value="K/3" {{ $employee->status_ptkp == 'K/3' ? 'selected' : '' }}>K/3 (Child 3)</option>
                        </select>
                    </div>
                    <div class="flex items-center pt-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="has_npwp" value="1" {{ $employee->has_npwp ? 'checked' : '' }} class="w-5 h-5 rounded text-violet-600 focus:ring-violet-500">
                            <span class="text-sm font-medium text-slate-600">Having a Tax Identification Number?</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Bank Name</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Account Number</label>
                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Account Holder</label>
                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $employee->bank_account_holder) }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                </div>
            </div>
        </div>

    </div>

    <div class="mt-8 flex justify-end gap-4 border-t border-slate-200 pt-6">
        <a href="{{ route('admin.employees.index') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition">Cancel</a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-900/20">
            <i class="fa-solid fa-save mr-2"></i> Update Data
        </button>
    </div>

</form>

@endsection
