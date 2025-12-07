<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Absensi')</title>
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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Smooth Custom Scrollbar */
        html::-webkit-scrollbar {
            width: 8px;
        }

        html::-webkit-scrollbar-track {
            background: #f4f4f5;
        }

        html::-webkit-scrollbar-thumb {
            background: #d4d4d8;
            border-radius: 10px;
        }

        html::-webkit-scrollbar-thumb:hover {
            background: #a1a1aa;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-600 antialiased selection:bg-violet-500 selection:text-white"
    x-data="{ logoutModalOpen: false }">

    <div
        class ="lg:hidden flex items-center justify-between p-4 bg-white border-b border-slate-200 sticky
    top-0 z-50">
        <div class="font-bold text-xl text-slate-900">OrnotAttendence<span class="text-violet-600">.</span></div>
        <button class="text-slate-500 hover:text-slate-700">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
    </div>

    <div class="flex min-h-screen relative">

        <aside
            class="hidden lg:flex flex-col w-72 bg-[#0F172A] text-slate-400 sticky top-0 h-screen z-40 shadow-2xl overflow-y-auto border-r border-slate-800/50">

            <div class="h-24 flex items-center px-8">
                <div class="flex items-center gap-3 text-white">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-violet-500/20">
                        <img src="/logo.png" alt="Logo App"
                            class="w-10 h-10 rounded-xl shadow-lg shadow-violet-500/20 object-cover">
                    </div>
                    <div>
                        <h1 class="font-bold text-xl tracking-tight">OrnotAttendence</h1>
                        <p class="text-[10px] text-slate-500 font-medium uppercase tracking-widest">HRIS Sistem</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <div>
                    <a href="{{ url('/admin/dashboard') }}"
                        class="group flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl {{ request()->is('dashboard') ? 'bg-violet-600/10 text-white shadow-sm shadow-violet-500/10' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' }} transition-all">
                        <i
                            class="{{ request()->is('dashboard') ? 'text-violet-400' : 'text-slate-500 group-hover:text-slate-300' }} fa-solid fa-chart-pie w-5 text-center transition-colors"></i>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div x-data="{ open: {{ request()->is('employees*', 'divisions*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="flex items-center justify-between w-full px-4 py-3 text-sm font-medium text-slate-400 rounded-xl hover:bg-slate-800/50 hover:text-slate-200 transition-all group">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-users w-5 text-center text-slate-500 group-hover:text-slate-300"></i>
                            <span>Personnel</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"
                            :class="open ? 'rotate-180 text-violet-400' : ''"></i>
                    </button>

                    <div x-show="open" x-collapse class="space-y-1 mt-1">
                        <a href="{{ route('admin.employees.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Employee Data
                        </a>
                        <a href="{{ route('admin.divisions.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Division
                        </a>
                        <a href="{{ route('admin.positions.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Position
                        </a>
                    </div>
                </div>

                <div x-data="{ open: {{ request()->is('attendance*', 'leaves*', 'shifts*', 'holidays*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="flex items-center justify-between w-full px-4 py-3 text-sm font-medium text-slate-400 rounded-xl hover:bg-slate-800/50 hover:text-slate-200 transition-all group">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-clock w-5 text-center text-slate-500 group-hover:text-slate-300"></i>
                            <span>Attendance & Cuti</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"
                            :class="open ? 'rotate-180 text-violet-400' : ''"></i>
                    </button>

                    <div x-show="open" x-collapse class="space-y-1 mt-1">
                        <a href="{{ route('admin.attendances.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Attendance Data
                        </a>
                        <a href="{{ route('admin.leaves.index') }}"
                            class="flex justify-between items-center pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            <span>Cuti Application</span>
                        </a>
                        <a href="{{ route('admin.holidays.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Holiday
                        </a>
                    </div>
                </div>

                <div x-data="{ open: {{ request()->is('payroll*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="flex items-center justify-between w-full px-4 py-3 text-sm font-medium text-slate-400 rounded-xl hover:bg-slate-800/50 hover:text-slate-200 transition-all group">
                        <div class="flex items-center gap-3">
                            <i
                                class="fa-solid fa-wallet w-5 text-center text-slate-500 group-hover:text-slate-300"></i>
                            <span>Finance</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"
                            :class="open ? 'rotate-180 text-violet-400' : ''"></i>
                    </button>

                    <div x-show="open" x-collapse class="space-y-1 mt-1">
                        <a href="{{ route('admin.payrolls.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Payroll / Salary
                        </a>
                        <a href="{{ route('admin.allowances.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Allowance Settings
                        </a>
                    </div>
                </div>

                <div x-data="{ open: {{ request()->is('reports*', 'settings*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="flex items-center justify-between w-full px-4 py-3 text-sm font-medium text-slate-400 rounded-xl hover:bg-slate-800/50 hover:text-slate-200 transition-all group">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-gears w-5 text-center text-slate-500 group-hover:text-slate-300"></i>
                            <span>Sistem</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"
                            :class="open ? 'rotate-180 text-violet-400' : ''"></i>
                    </button>

                    <div x-show="open" x-collapse class="space-y-1 mt-1">
                        <a href="{{ route('admin.kiosk.scan') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Scan Qr
                        </a>
                        <a href="{{ route('admin.qr-tokens.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Qr Token
                        </a>
                        <a href="{{ route('admin.reports.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Report
                        </a>
                        <a href="{{ route('admin.activity-logs.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Activity Log
                        </a>
                        <a href="{{ route('admin.settings.index') }}"
                            class="block pl-12 pr-4 py-2 text-sm text-slate-500 hover:text-violet-400 hover:translate-x-1 transition-all">
                            Settings
                        </a>
                    </div>
                </div>

            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">

            <header class="px-8 py-5 flex items-center justify-between bg-[#F8FAFC] z-20 relative">

                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">@yield('header_title', 'Overview')</h2>
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mt-1">
                        <span>App</span>
                        <i class="fa-solid fa-chevron-right text-[8px] opacity-50"></i>
                        <span class="text-violet-600">@yield('breadcrumb', 'Dashboard')</span>
                    </div>
                </div>

                <div class="flex items-center gap-4">

                    <div class="h-8 w-px bg-slate-200 mx-1 hidden md:block"></div>

                    <div x-data="{ open: false }" class="relative">

                        <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">
                            <div class="hidden md:block text-right">
                                <p class="text-sm font-bold text-slate-700 group-hover:text-violet-700 transition">
                                    {{ Auth::user()->name }}</p>
                                <p class="text-[10px] font-medium text-slate-400 uppercase tracking-wider">
                                    {{ Auth::user()->role }}</p>
                            </div>
                            <div class="relative">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random&color=fff"
                                    alt="{{ auth()->user()->name }}"
                                    class="w-10 h-10 rounded-full border-2 border-white shadow-sm group-hover:shadow-md group-hover:ring-2 ring-violet-100 transition object-cover">
                                <div
                                    class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full">
                                </div>
                            </div>
                            <i
                                class="fa-solid fa-chevron-down text-xs text-slate-400 group-hover:text-violet-500 transition ml-1"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                            class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden z-50"
                            style="display: none;">

                            <div class="px-5 py-3 bg-slate-50 border-b border-slate-100 md:hidden">
                                <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-500">admin@orbit.com</p>
                            </div>

                            <div class="p-2 space-y-1">
                                <a href="{{ route('admin.profile.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-slate-600 rounded-xl hover:bg-violet-50 hover:text-violet-700 transition">
                                    <i class="fa-regular fa-circle-user w-4"></i> My Profile
                                </a>
                            </div>

                            <div class="h-px bg-slate-100 my-1"></div>

                            <div class="p-2">
                                <button @click="logoutModalOpen = true" type="button"
                                    class="flex w-full items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-600 rounded-xl hover:bg-red-50 transition group">
                                    <i
                                        class="fa-solid fa-arrow-right-from-bracket w-4 group-hover:scale-110 transition-transform"></i>
                                    Log Out
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </header>
            <main class="flex-1 px-4 lg:px-8 pb-12">
                @yield('content')
            </main>

            <footer class="mt-auto border-t border-slate-200 bg-white py-8 px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-sm text-slate-500">
                        &copy; 2025 <span class="font-bold text-slate-800">Ornot Group</span>. All rights reserved.
                    </div>
                </div>
            </footer>

        </div>
    </div>
    <div x-show="logoutModalOpen" style="display: none;" class="relative z-[999]" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">

        <div x-show="logoutModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">

                <div x-show="logoutModalOpen" @click.outside="logoutModalOpen = false"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">

                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
                            </div>

                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-slate-900" id="modal-title"> Logout
                                    Confirmation</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">
                                        Are you sure you want to end this session? You will need to enter your
                                        credentials again to log back in.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit"
                                class="inline-flex w-full justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all hover:shadow-lg hover:shadow-red-500/30">
                                Yes, Logout
                            </button>
                        </form>

                        <button type="button" @click="logoutModalOpen = false"
                            class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-all">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl border border-slate-700">

            <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">
                <i class="fa-solid fa-check text-sm"></i>
            </div>

            <div>
                <h6 class="font-bold text-sm text-white">Succes!</h6>
                <p class="text-xs text-slate-300">{{ session('success') }}</p>
            </div>

            <button @click="show = false" class="ml-4 text-slate-500 hover:text-white transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show"
            class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-red-900 text-white px-6 py-4 rounded-2xl shadow-2xl border border-red-700">
            <div class="w-8 h-8 rounded-full bg-red-500/20 flex items-center justify-center text-red-400">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
            </div>
            <div>
                <h6 class="font-bold text-sm text-white">Error!</h6>
                <p class="text-xs text-red-200">{{ session('error') }}</p>
            </div>
            <button @click="show = false" class="ml-4 text-red-300 hover:text-white"><i
                    class="fa-solid fa-xmark"></i></button>
        </div>
    @endif
</body>

</html>
