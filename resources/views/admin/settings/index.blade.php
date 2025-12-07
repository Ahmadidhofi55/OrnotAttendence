@extends('layout.app')

@section('title', 'Application Settings')
@section('header_title', 'Application Settings')
@section('breadcrumb', 'System Configuration')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="bg-violet-50 border border-violet-100 rounded-2xl p-6 mb-8 flex items-start gap-4">
        <div class="w-10 h-10 rounded-full bg-violet-100 flex items-center justify-center text-violet-600 flex-shrink-0">
            <i class="fa-solid fa-sliders text-xl"></i>
        </div>
        <div>
            <h4 class="font-bold text-violet-900">Global Configuration</h4>
            <p class="text-sm text-violet-700 mt-1">
                Changes made here will affect the entire application immediately. Please be careful when modifying system variables.
            </p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-lg overflow-hidden">

            <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-lg text-slate-800">General Settings</h3>
            </div>

            <div class="p-8 space-y-6">

                @foreach($settings as $setting)

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start border-b border-slate-50 pb-6 last:border-0 last:pb-0">

                        <div class="md:col-span-1">
                            <label class="text-sm font-bold text-slate-700 block mb-1">
                                {{ ucwords(str_replace('_', ' ', $setting->key)) }}
                            </label>
                            <p class="text-[10px] text-slate-400 font-mono">key: {{ $setting->key }}</p>
                        </div>

                        <div class="md:col-span-2">

                            @if($setting->type == 'textarea')
                                <textarea name="{{ $setting->key }}" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm transition">{{ $setting->value }}</textarea>

                            @elseif($setting->type == 'boolean')
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="{{ $setting->key }}" value="1" class="sr-only peer" {{ $setting->value == '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-violet-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-violet-600"></div>
                                    <span class="ml-3 text-sm font-medium text-slate-600">
                                        {{ $setting->value == '1' ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </label>

                            @else
                                <input type="{{ $setting->type == 'email' ? 'email' : 'text' }}"
                                       name="{{ $setting->key }}"
                                       value="{{ $setting->value }}"
                                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-sm transition">
                            @endif

                        </div>
                    </div>

                @endforeach

            </div>

            <div class="bg-slate-50 px-8 py-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-8 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-900/20 flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
            </div>

        </div>
    </form>

</div>

@endsection
