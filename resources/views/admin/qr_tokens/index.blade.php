@extends('layout.app')

@section('title', 'QR Tokens')
@section('header_title', 'Access Tokens History')
@section('breadcrumb', 'Security')

@section('content')

<div x-data="{ deleteModalOpen: false, deleteAction: '' }">

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">

        <div class="relative w-full md:w-72">
            <form method="GET" action="{{ route('admin.qr-tokens.index') }}">
                <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 shadow-sm"
                       placeholder="Search Employee...">
            </form>
        </div>

        <a href="{{ route('admin.qr-tokens.create') }}" class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-violet-600/20 flex items-center gap-2">
            <i class="fa-solid fa-qrcode"></i> Generate New Token
        </a>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Generated At</th>
                        <th class="px-6 py-4">Expires At</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($tokens as $token)
                    <tr class="group hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($token->user->name) }}&background=random&color=fff"
                                     class="w-8 h-8 rounded-full border border-slate-100">
                                <div>
                                    <p class="font-bold text-slate-700">{{ $token->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $token->user->nik }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-500">
                            {{ $token->created_at->format('d M H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-700">{{ $token->expires_at->format('H:i') }}</span>
                                <span class="text-xs text-slate-400">
                                    {{ $token->expires_at->format('d M Y') }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($token->expires_at->isFuture())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-600 animate-pulse"></span>
                                    Active ({{ $token->expires_at->diffForHumans() }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                    Expired
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                @if($token->expires_at->isFuture())
                                    <a href="{{ route('admin.qr-tokens.show', $token->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition" title="View Code">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                @else
                                    <button disabled class="p-2 rounded-lg text-slate-300 cursor-not-allowed">
                                        <i class="fa-solid fa-eye-slash"></i>
                                    </button>
                                @endif

                                <button @click="deleteModalOpen = true; deleteAction = '{{ route('admin.qr-tokens.destroy', $token->id) }}'"
                                        class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $tokens->links() }}
        </div>
    </div>

    <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" role="dialog" aria-modal="true">
        <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-slate-900">Revoke Token?</h3>
                                <div class="mt-2"><p class="text-sm text-slate-500">The QR code associated with this record will no longer be valid.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <form :action="deleteAction" method="POST" class="w-full sm:w-auto">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">Yes, Delete</button>
                        </form>
                        <button type="button" @click="deleteModalOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
