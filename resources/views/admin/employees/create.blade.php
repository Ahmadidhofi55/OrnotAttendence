@extends('layout.app')

@section('title', 'Create Employee | OrnotAttendence')
@section('header_title', 'Create Employee')
@section('breadcrumb', 'Create Employee Data')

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
    <form action="{{ route('admin.employees.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-user-lock text-violet-600"></i> Account & Login
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">FullName<span
                                class="text-red-500">*</span></label>
                        <input type="text" name="name" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email <span
                                    class="text-red-500">*</span></label>
                            <input type="email" name="email" required
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Role</label>
                            <select name="role"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                                <option value="user">Employee (User)</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password <span
                                class="text-red-500">*</span></label>
                        <input type="password" name="password" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-id-card text-violet-600"></i> Employee Data
                </h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">
                                NIK
                                <span class="text-red-500">*</span>
                                <small class="text-slate-400 font-normal">(Otomatis by System)</small>
                            </label>

                            <input type="text" name="nik" required readonly disabled
                                value="Otomatis Field "
                                class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Join Date</label>
                            <input type="date" name="join_date" required
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Position <span
                                class="text-red-500">*</span></label>
                        <select name="position_id" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                            <option value="">-- Select Position --</option>
                            @foreach ($positions as $pos)
                                <option value="{{ $pos->id }}">{{ $pos->name }} ({{ $pos->division->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Office Location</label>
                        <select name="office_id"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                            <option value="">-- Select Office --</option>
                            @if (isset($offices))
                                @foreach ($offices as $office)
                                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                                @endforeach
                            @else
                                <option value="" disabled>Office data not available</option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-address-book text-violet-600"></i> Profile & Contact
                </h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Place of Birth</label>
                            <input type="text" name="birth_place"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Date of Birth</label>
                            <input type="date" name="birth_date"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Phone<span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="phone" required
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Emergency Contact</label>
                            <input type="text" name="emergency_contact"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Full Address</label>
                        <textarea name="address" rows="3"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm"></textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-file-invoice-dollar text-violet-600"></i> Payroll & Bank
                </h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Status PTKP</label>
                            <select name="status_ptkp"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 transition text-sm">
                                <option value="TK/0">TK/0 (Singgle)</option>
                                <option value="K/0">K/0 (Married)</option>
                                <option value="K/1">K/1 (Child 1)</option>
                                <option value="K/2">K/2 (Child 2)</option>
                                <option value="K/3">K/3 (Child 3)</option>
                            </select>
                        </div>
                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="has_npwp" value="1" checked
                                    class="w-5 h-5 rounded text-violet-600 focus:ring-violet-500">
                                <span class="text-sm font-medium text-slate-600">Having a Tax Identification Number?</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Bank Name</label>
                            <input type="text" name="bank_name" placeholder="BCA"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Account Number</label>
                            <input type="text" name="bank_account_number"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Account Holder</label>
                        <input type="text" name="bank_account_holder"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-8 flex justify-end gap-4 border-t border-slate-200 pt-6">
            <a href="{{ route('admin.employees.index') }}"
                class="px-6 py-3 rounded-xl bg-white border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition">Cancel</a>
            <button type="submit"
                class="px-8 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-900/20">
                <i class="fa-solid fa-save mr-2"></i> Save Employee Data
            </button>
        </div>

    </form>

@endsection
