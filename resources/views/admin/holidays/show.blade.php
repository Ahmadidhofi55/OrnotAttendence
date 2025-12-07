@extends('layout.app')

@section('title', 'Holiday Details')
@section('header_title', 'Holiday Details')
@section('breadcrumb', 'Time Management')

@section('content')

<div x-data="{ deleteModalOpen: false }">

    <div class="mb-6">
        <a href="{{ route('admin.holidays.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="space-y-6">
            <div class="bg-gradient-to-br from-red-500 to-pink-600 rounded-[2rem] p-8 text-white shadow-xl shadow-red-500/20 text-center relative overflow-hidden">
                
                <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')]"></div>

                <p class="text-sm font-medium text-white/80 uppercase tracking-widest mb-4">Date of Event</p>
                
                <div class="bg-white/20 backdrop-blur-md rounded-3xl p-6 border border-white/20 inline-block w-full">
                    <span class="block text-xl font-bold uppercase mb-2">{{ $holiday->holiday_date->format('F') }}</span>
                    <span class="block text-7xl font-bold tracking-tighter mb-2">{{ $holiday->holiday_date->format('d') }}</span>
                    <span class="block text-lg font-medium opacity-90">{{ $holiday->holiday_date->format('l, Y') }}</span>
                </div>

                <div class="mt-6">
                    @if($holiday->holiday_date->isFuture())
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-white text-red-600 rounded-full text-xs font-bold shadow-sm">
                            <i class="fa-solid fa-hourglass-half"></i>
                            In {{ $holiday->holiday_date->diffForHumans(null, true) }}
                        </span>
                    @elseif($holiday->holiday_date->isToday())
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-white text-green-600 rounded-full text-xs font-bold shadow-sm">
                            <i class="fa-solid fa-check"></i>
                            Happening Today!
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-black/20 text-white rounded-full text-xs font-bold border border-white/10">
                            <i class="fa-solid fa-history"></i>
                            Passed
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-[2rem] p-8 border border-slate-200/60 shadow-sm">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-2">Holiday Title</p>
                        <h1 class="text-3xl font-bold text-slate-800">{{ $holiday->title }}</h1>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-red-500 text-xl">
                        <i class="fa-solid fa-mug-hot"></i>
                    </div>
                </div>

                <div class="prose prose-slate max-w-none">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">Description / Notes</p>
                    <p class="text-slate-600 leading-relaxed text-sm bg-slate-50 p-6 rounded-2xl border border-slate-100">
                        {{ $holiday->description ?? 'No specific description provided for this holiday.' }}
                    </p>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Created At</p>
                        <p class="text-sm font-medium text-slate-700">{{ $holiday->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Last Updated</p>
                        <p class="text-sm font-medium text-slate-700">{{ $holiday->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.holidays.edit', $holiday->id) }}" class="flex items-center justify-center gap-2 py-3.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold hover:bg-slate-50 transition shadow-sm">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Data
                </a>
                
                <button @click="deleteModalOpen = true" class="flex items-center justify-center gap-2 py-3.5 rounded-xl bg-red-50 text-red-600 border border-red-100 font-bold hover:bg-red-100 transition shadow-sm">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            </div>

        </div>

    </div>

    <div x-show="deleteModalOpen" style="display: none;" class="relative z-[999]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="deleteModalOpen" @click.outside="deleteModalOpen = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-slate-900">Delete Holiday?</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">
                                        Are you sure you want to remove <strong>{{ $holiday->title }}</strong> from the calendar? This cannot be undone.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <form action="{{ route('admin.holidays.destroy', $holiday->id) }}" method="POST" class="w-full sm:w-auto">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">
                                Yes, Delete
                            </button>
                        </form>
                        <button type="button" @click="deleteModalOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection