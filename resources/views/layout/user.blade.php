<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Employee Portal')</title>

    <link rel="apple-touch-icon" sizes="57x57" href="/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body x-data="{ logoutModalOpen: false, mobileMenuOpen: false }" class="bg-slate-50 text-slate-600 antialiased min-h-screen flex flex-col">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">

                <div class="flex items-center gap-8">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-violet-600 flex items-center justify-center text-white">
                            <img src="/logo.png" alt="Logo" class="w-6 h-6 object-contain">
                        </div>
                        <span class="font-bold text-lg tracking-tight text-slate-800">OrnotAttendence<span
                                class="text-violet-600">
                    </div>

                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('user.dashboard') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.dashboard') ? 'bg-violet-50 text-violet-700' : 'text-slate-500 hover:text-slate-900' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('user.attendance') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.attendance') ? 'bg-violet-50 text-violet-700' : 'text-slate-500 hover:text-slate-900' }}">
                            Riwayat
                        </a>
                        <a href="{{ route('user.payslip') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.payslip') ? 'bg-violet-50 text-violet-700' : 'text-slate-500 hover:text-slate-900' }}">
                            Payslip
                        </a>
                        <a href="{{ route('user.leaves.index') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.leaves.index') ? 'bg-violet-50 text-violet-700' : 'text-slate-500 hover:text-slate-900' }}">
                            My Requests
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-4">

                    <div class="hidden md:block relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                            <span class="text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</span>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&color=fff"
                                class="w-8 h-8 rounded-full border border-slate-200">
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false" x-cloak
                            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1 origin-top-right z-50">
                            <a href="{{ route('user.profile') }}"
                                class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Profile</a>

                            <button @click="logoutModalOpen = true; open = false"
                                class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Logout</button>
                        </div>
                    </div>

                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenuOpen" x-collapse class="md:hidden border-t border-slate-100 bg-white">
            <div class="px-4 pt-2 pb-4 space-y-1">
                <div class="flex items-center gap-3 px-3 py-3 border-b border-slate-50 mb-2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&color=fff"
                        class="w-10 h-10 rounded-full">
                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <a href="{{ route('user.dashboard') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('user.dashboard') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    Dashboard
                </a>
                <a href="{{ route('user.attendance') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('user.attendance') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    Riwayat Absensi
                </a>
                <a href="{{ route('user.payslip') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('user.payslip') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    Slip Gaji
                </a>
                <a href="{{ route('user.leaves.index') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('user.leaves.index') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    My Requests
                </a>

                <button @click="logoutModalOpen = true; mobileMenuOpen = false" type="button"
                    class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50 mt-4 border-t border-slate-100 pt-2">
                    <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Logout
                </button>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 mt-auto">
        <div class="max-w-5xl mx-auto px-4 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Ornot Group. Employee Portal.
        </div>
    </footer>

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed bottom-5 left-1/2 -translate-x-1/2 md:left-auto md:right-5 md:translate-x-0 z-50 flex items-center gap-3 bg-slate-900 text-white px-6 py-3 rounded-full shadow-2xl text-sm font-medium">
            <i class="fa-solid fa-check-circle text-green-400"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            class="fixed bottom-5 left-1/2 -translate-x-1/2 md:left-auto md:right-5 md:translate-x-0 z-50 flex items-center gap-3 bg-red-600 text-white px-6 py-3 rounded-full shadow-2xl text-sm font-medium">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div x-show="logoutModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/80 backdrop-blur-sm">
        <div @click.outside="logoutModalOpen = false" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-2xl w-full max-w-sm p-6 text-center shadow-2xl">

            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 mb-4">
                <i class="fa-solid fa-arrow-right-from-bracket text-red-600 text-2xl"></i>
            </div>

            <h3 class="text-xl font-bold text-slate-800 mb-2">Confirm Logout</h3>
            <p class="text-sm text-slate-500 mb-6">Are you sure you want to end your current session?</p>

            <form method="POST" action="{{ route('logout') }}" class="flex gap-3 justify-center">
                @csrf
                <button type="button" @click="logoutModalOpen = false"
                    class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-red-600 text-white font-bold hover:bg-red-500 transition">
                    Yes, Logout
                </button>
            </form>
        </div>
    </div>
</body>

</html>
