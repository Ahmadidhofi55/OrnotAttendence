@extends('layout.auth')

@section('title', 'Login | OrnotAttendence')

@section('content')

    <div class="mb-8">
        <h3 class="text-3xl font-bold text-gray-800">Wellcome!</h3>
        <p class="text-gray-500 mt-2">Log in to access the Admin or User panel.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r">
            <p class="font-bold">Login Failed!</p>
            <p>{{ $errors->first() }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" required autofocus
                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                placeholder="name@email.com">
        </div>

        <div x-data="{ show: false }">
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" name="password" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                    placeholder="••••••••">
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                    <i x-show="!show" class="fa-solid fa-eye"></i>

                    <i x-show="show" x-cloak class="fa-solid fa-eye-slash"></i>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center text-gray-600 cursor-pointer hover:text-gray-800">
                <input type="checkbox" name="remember"
                    class="w-4 h-4 border-gray-300 rounded text-indigo-600 focus:ring-indigo-500 transition">
                <span class="ml-2">Remember Me</span>
            </label>
        </div>
        <button type="submit"
            class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-xl hover:bg-indigo-700 transition shadow-lg">
            Login
        </button>
    </form>

@endsection
