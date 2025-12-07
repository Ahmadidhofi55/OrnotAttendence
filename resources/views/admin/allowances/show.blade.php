@extends('layout.app')

@section('title', 'Allowance Details')
@section('header_title', 'Allowance Details')
@section('breadcrumb', 'Finance')

@section('content')

    <div x-data="{ assignModalOpen: false, deleteModalOpen: false, deleteAction: '' }">

        <div class="mb-6">
            <a href="{{ route('admin.allowances.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="space-y-6">
                <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-5">
                        <i class="fa-solid fa-wallet text-9xl text-slate-800"></i>
                    </div>

                    <div class="relative z-10">
                        <div class="mb-4">
                            {!! $allowance->type_badge !!}
                        </div>

                        <h2 class="text-2xl font-bold text-slate-800 mb-1">{{ $allowance->name }}</h2>
                        <p class="text-sm text-slate-500">Created {{ $allowance->created_at->format('d M Y') }}</p>

                        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Recipients</p>
                                <p class="text-2xl font-bold text-slate-700">{{ $allowance->users->count() }}</p>
                            </div>
                            <div
                                class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.allowances.edit', $allowance->id) }}"
                        class="flex items-center justify-center gap-2 py-3 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50 transition shadow-sm">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    <button
                        @click="deleteModalOpen = true; deleteAction = '{{ route('admin.allowances.destroy', $allowance->id) }}'"
                        class="flex items-center justify-center gap-2 py-3 rounded-xl bg-red-50 text-red-600 border border-red-100 text-sm font-bold hover:bg-red-100 transition shadow-sm">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-lg text-slate-800">Assigned Employees</h3>
                        <button @click="assignModalOpen = true"
                            class="px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-lg hover:bg-slate-800 transition flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> Assign Employee
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                                <tr>
                                    <th class="px-8 py-3">Employee</th>
                                    <th class="px-6 py-3 text-right">Amount (Rp)</th>
                                    <th class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($allowance->users as $user)
                                    <tr class="hover:bg-slate-50 transition group">
                                        <td class="px-8 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                                    {{ substr($user->name, 0, 2) }}
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-700">{{ $user->name }}</p>
                                                    <p class="text-xs text-slate-400">{{ $user->position->name ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right font-mono font-bold text-slate-700">
                                            {{ number_format($user->pivot->amount, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <form
                                                action="{{ route('admin.allowances.remove', ['allowance' => $allowance->id, 'user' => $user->id]) }}"
                                                method="POST" onsubmit="return confirm('Remove this employee?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-red-600 transition"
                                                    title="Remove">
                                                    <i class="fa-solid fa-circle-minus"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-8 py-10 text-center text-slate-400 italic">
                                            No employees assigned to this allowance yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div x-show="assignModalOpen" style="display: none;" class="relative z-[999]" role="dialog" aria-modal="true">
            <div x-show="assignModalOpen" x-transition.opacity
                class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="assignModalOpen" @click.outside="assignModalOpen = false"
                        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                        <form action="{{ route('admin.allowances.assign', $allowance->id) }}" method="POST">
                            @csrf
                            <div class="bg-white px-6 py-6">
                                <h3 class="text-lg font-bold text-slate-900 mb-4">Assign to Employee</h3>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Select
                                            Employee</label>
                                        <select name="user_id" required
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm">
                                            <option value="">-- Choose One --</option>
                                            @foreach ($users as $u)
                                                <option value="{{ $u->id }}">{{ $u->name }} -
                                                    {{ $u->position->name ?? 'No Pos' }}</option>
                                            @endforeach
                                        </select>
                                        @if ($users->isEmpty())
                                            <p class="text-[10px] text-orange-500 mt-1">* All employees already assigned.
                                            </p>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Amount
                                            (Rp)</label>
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                            <input type="number" name="amount" required placeholder="0"
                                                class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm font-mono font-bold text-slate-700">
                                        </div>
                                        <p class="text-[10px] text-slate-400 mt-1">Specific amount for this employee.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2">
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white shadow-lg hover:bg-slate-800 sm:w-auto transition-all">
                                    Save Assignment
                                </button>
                                <button type="button" @click="assignModalOpen = false"
                                    class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-all">
                                    Cancel
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" role="dialog" aria-modal="true">

            <div x-show="deleteModalOpen" x-transition.opacity
                class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div
                                    class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                    <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-base font-semibold leading-6 text-slate-900">Delete Allowance?</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-slate-500">
                                            Are you sure you want to delete <strong>{{ $allowance->name }}</strong>? This
                                            action cannot be undone.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                            <form :action="deleteAction" method="POST" class="w-full sm:w-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">
                                    Yes, Delete
                                </button>
                            </form>

                            <button type="button" @click="deleteModalOpen = false"
                                class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-all">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
