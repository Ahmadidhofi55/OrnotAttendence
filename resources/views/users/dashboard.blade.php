@extends('layout.user')

@section('title', 'OrnotAttendence | Employee Dashboard')

@section('content')
    <script src="/js/qrious.min.js"></script>

    <div x-data="{
        qrModalOpen: false,
        leaveModalOpen: false,
        qrCodeValue: '',
        timer: 0,
        isLoadingQr: false,

        // Fungsi Generate QR
        generateMyQr() {
            this.qrModalOpen = true;
            this.isLoadingQr = true;
            this.qrCodeValue = '';

            fetch('{{ route('user.generate.qr') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    this.isLoadingQr = false;
                    if (data.status === 'success') {
                        this.qrCodeValue = data.qr_code;
                        this.timer = data.expires_in;

                        // Render QR
                        new QRious({
                            element: document.getElementById('my-qr-canvas'),
                            value: data.qr_code,
                            size: 250,
                            level: 'H'
                        });

                        // Hitung Mundur
                        let interval = setInterval(() => {
                            this.timer--;
                            if (this.timer <= 0 || !this.qrModalOpen) {
                                clearInterval(interval);
                                if (this.timer <= 0) this.qrCodeValue = '';
                            }
                        }, 1000);
                    }
                })
                .catch(err => {
                    this.isLoadingQr = false;
                    console.error(err);
                });
        }
    }">

        <div
            class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl relative overflow-hidden mb-8 border border-slate-800">
            <div
                class="absolute top-0 right-0 w-96 h-96 bg-violet-600/20 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none">
            </div>

            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-5 text-center md:text-left flex-col md:flex-row">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&color=fff&size=128"
                            class="w-20 h-20 rounded-full border-4 border-white/10 shadow-md">
                        <div class="absolute bottom-1 right-1 w-4 h-4 bg-green-500 border-2 border-slate-900 rounded-full">
                        </div>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Welcome Back,</p>
                        <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                        <p class="text-sm text-slate-400">{{ $user->position->name ?? 'Employee' }} &bull;
                            {{ $user->nik }}</p>
                    </div>
                </div>

                <button @click="generateMyQr()"
                    class="group flex items-center gap-4 bg-white text-slate-900 pl-4 pr-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-violet-50 transition transform hover:scale-105 active:scale-95">
                    <div class="w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div class="text-left">
                        <span class="block text-xs text-slate-500 font-normal">Tap to Scan</span>
                        <span class="block text-sm">Show Digital ID</span>
                    </div>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

            <div
                class="bg-white p-5 rounded-[2rem] border border-slate-200/60 shadow-sm col-span-2 md:col-span-1 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <i class="fa-solid fa-clock text-4xl"></i>
                </div>
                <p class="text-xs text-slate-400 font-bold uppercase mb-2">Today's Status</p>

                @if ($todayAttendance)
                    @if ($todayAttendance->clock_out_time)
                        <div class="text-green-600 font-bold text-xl flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> Done
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Out: {{ $todayAttendance->clock_out_time->format('H:i') }}
                        </p>
                    @else
                        <div class="text-blue-600 font-bold text-xl flex items-center gap-2">
                            <span class="relative flex h-3 w-3">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                            </span>
                            Working
                        </div>
                        <p class="text-xs text-slate-500 mt-1">In: {{ $todayAttendance->clock_in_time->format('H:i') }}</p>
                    @endif
                @else
                    <div class="text-slate-400 font-bold text-xl flex items-center gap-2">
                        <i class="fa-solid fa-mug-hot"></i> Absent
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Not clocked in yet</p>
                @endif
            </div>

            <button @click="leaveModalOpen = true"
                class="bg-violet-50 p-5 rounded-[2rem] border border-violet-100 shadow-sm hover:bg-violet-100 transition text-left group flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -right-4 -top-4 text-violet-200 text-6xl opacity-50 group-hover:scale-110 transition">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>
                <div
                    class="w-10 h-10 rounded-full bg-white text-violet-600 flex items-center justify-center mb-2 shadow-sm relative z-10">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <p class="text-sm font-bold text-violet-900 relative z-10">Request Leave</p>
                <p class="text-[10px] text-violet-600 relative z-10">Sick / Permit</p>
            </button>

            <div class="bg-white p-5 rounded-[2rem] border border-slate-200/60 shadow-sm flex flex-col justify-center">
                <p class="text-xs text-slate-400 font-bold uppercase mb-1">Annual Leave</p>
                <p class="text-3xl font-bold text-slate-800">{{ $user->leave_balance }}</p>
                <p class="text-[10px] text-slate-400">Days Remaining</p>
            </div>

            <div class="bg-white p-5 rounded-[2rem] border border-slate-200/60 shadow-sm flex flex-col justify-center">
                <p class="text-xs text-slate-400 font-bold uppercase mb-1">Attendance</p>
                <p class="text-3xl font-bold text-slate-800">{{ $attendanceCount }}</p>
                <p class="text-[10px] text-slate-400">Days this month</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Recent History</h3>
                <a href="{{ route('user.attendance') }}" class="text-xs font-bold text-violet-600 hover:underline">View
                    All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentLogs as $log)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-slate-100 flex flex-col items-center justify-center text-slate-600 border border-slate-200">
                                <span
                                    class="text-[9px] font-bold uppercase leading-none tracking-wide">{{ $log->date->format('M') }}</span>
                                <span class="text-lg font-bold leading-none mt-0.5">{{ $log->date->format('d') }}</span>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-slate-700">
                                    {{ $log->status == 'late' ? 'Late Arrival' : 'On Time' }}</p>
                                <p class="text-xs text-slate-400 font-mono">
                                    {{ $log->clock_in_time->format('H:i') }}
                                    <span class="mx-1 text-slate-300">|</span>
                                    {{ $log->clock_out_time ? $log->clock_out_time->format('H:i') : '--:--' }}
                                </p>
                            </div>
                        </div>

                        <div>
                            @if ($log->status == 'late')
                                <span
                                    class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full border border-amber-200">Late</span>
                            @else
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full border border-green-200">Present</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-slate-400 text-sm">No attendance records found yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div x-show="qrModalOpen" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/90 backdrop-blur-sm p-4">
            <div @click.outside="qrModalOpen = false" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                class="bg-white rounded-[2.5rem] w-full max-w-sm p-8 text-center shadow-2xl relative overflow-hidden">

                <button @click="qrModalOpen = false"
                    class="absolute top-4 right-4 w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-200 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <h3 class="text-xl font-bold text-slate-800 mb-1">Digital ID Pass</h3>
                <p class="text-xs text-slate-500 mb-6">Scan at the kiosk to Clock In/Out</p>

                <div class="bg-white border-4 border-slate-900 rounded-3xl p-4 inline-block shadow-lg relative">
                    <canvas id="my-qr-canvas"></canvas>

                    <div x-show="isLoadingQr" class="absolute inset-0 flex items-center justify-center bg-white z-10">
                        <i class="fa-solid fa-spinner fa-spin text-4xl text-violet-600"></i>
                    </div>

                    <div x-show="timer <= 0 && !isLoadingQr"
                        class="absolute inset-0 flex flex-col items-center justify-center bg-white/90 backdrop-blur-sm z-10 text-red-500">
                        <i class="fa-solid fa-triangle-exclamation text-3xl mb-2"></i>
                        <span class="text-xs font-bold">EXPIRED</span>
                        <button @click="generateMyQr()"
                            class="mt-2 px-3 py-1 bg-red-100 text-red-600 text-[10px] font-bold rounded-lg hover:bg-red-200">Refresh</button>
                    </div>
                </div>

                <div class="mt-6">
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Valid For</p>
                    <div class="font-mono text-2xl font-bold flex justify-center items-center gap-2"
                        :class="timer < 10 ? 'text-red-500 animate-pulse' : 'text-slate-700'">
                        <i class="fa-regular fa-clock text-lg"></i>
                        <span x-text="timer + 's'"></span>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="leaveModalOpen" style="display: none;"
            class="fixed inset-0 z-50 flex items-end md:items-center justify-center bg-slate-900/80 backdrop-blur-sm">
            <div @click.outside="leaveModalOpen = false" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="translate-y-full md:translate-y-10 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                class="bg-white w-full md:max-w-lg md:rounded-[2rem] rounded-t-[2rem] p-8 shadow-2xl h-[85vh] md:h-auto overflow-y-auto">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">Request Leave</h3>
                        <p class="text-xs text-slate-500">Submit a new request to HR</p>
                    </div>
                    <button @click="leaveModalOpen = false"
                        class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-200 transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form action="{{ route('user.leaves.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Leave Type</label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="cuti" class="peer sr-only" checked>
                                <div
                                    class="p-2 rounded-xl border border-slate-200 text-center hover:bg-slate-50 peer-checked:bg-violet-50 peer-checked:border-violet-500 peer-checked:text-violet-700 transition">
                                    <span class="text-xs font-bold">Annual</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="sakit" class="peer sr-only">
                                <div
                                    class="p-2 rounded-xl border border-slate-200 text-center hover:bg-slate-50 peer-checked:bg-violet-50 peer-checked:border-violet-500 peer-checked:text-violet-700 transition">
                                    <span class="text-xs font-bold">Sick</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="izin" class="peer sr-only">
                                <div
                                    class="p-2 rounded-xl border border-slate-200 text-center hover:bg-slate-50 peer-checked:bg-violet-50 peer-checked:border-violet-500 peer-checked:text-violet-700 transition">
                                    <span class="text-xs font-bold">Permit</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">From</label>
                            <input type="date" name="start_date" required
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Until</label>
                            <input type="date" name="end_date" required
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-slate-700">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Reason</label>
                        <textarea name="reason" rows="3" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-500/20 text-slate-700"
                            placeholder="Please explain..."></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Attachment (Optional)</label>
                        <input type="file" name="attachment"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                    </div>

                    <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-slate-900 text-white font-bold shadow-lg hover:bg-slate-800 transition mt-4 flex justify-center items-center gap-2">
                        <span>Submit Request</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection
