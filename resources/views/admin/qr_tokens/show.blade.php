@extends('layout.app')

@section('title', 'QR Access Token')
@section('header_title', 'QR Access Token')
@section('breadcrumb', 'Security')

@section('content')

<div class="max-w-md mx-auto">

    <div class="mb-6 text-center">
        <a href="{{ route('admin.qr-tokens.create') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-violet-600 transition">
            <i class="fa-solid fa-arrow-left"></i> Generate Another
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-200 relative">

        <div class="h-32 bg-slate-900 relative flex flex-col items-center justify-center">
            <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
            <span class="px-3 py-1 rounded-full bg-white/10 text-white text-[10px] font-bold border border-white/10 backdrop-blur-md mb-2">
                OFFICIAL PASS
            </span>
            <h1 class="text-white text-lg font-bold tracking-widest">OrnotAttendence</h1>
        </div>

        <div class="text-center -mt-10 relative z-10">
            <div class="relative inline-block">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($qrToken->user->name) }}&background=fff&color=0f172a&size=128&bold=true"
                     class="w-20 h-20 rounded-full border-4 border-white shadow-md">
                <div class="absolute bottom-0 right-0 w-5 h-5 bg-green-500 border-4 border-white rounded-full"></div>
            </div>
            <h2 class="text-xl font-bold text-slate-800 mt-2">{{ $qrToken->user->name }}</h2>
            <p class="text-sm text-slate-500">{{ $qrToken->user->position->name ?? 'Staff' }}</p>
            <p class="text-xs font-mono text-slate-400 mt-1">{{ $qrToken->user->nik }}</p>
        </div>

        <div class="p-8 flex flex-col items-center justify-center">
            <div class="p-4 bg-white border-2 border-dashed border-slate-200 rounded-2xl">
                <canvas id="qr-code"></canvas>
            </div>

            <p class="text-xs text-slate-400 mt-4 text-center max-w-[200px]">
                Scan this code at the terminal to verify your identity.
            </p>
        </div>

        <div x-data="timer('{{ $qrToken->expires_at->toIso8601String() }}')"
             x-init="start()"
             class="bg-slate-50 p-4 border-t border-slate-100 text-center">

            <p class="text-xs font-bold text-slate-400 uppercase mb-1">Expires In</p>

            <div class="flex justify-center items-center gap-1 font-mono text-xl font-bold text-red-600">
                <i class="fa-regular fa-clock text-base mr-1"></i>
                <span x-text="timeDisplay">Loading...</span>
            </div>
        </div>

    </div>

    <div class="mt-6 text-center">
        <button onclick="window.print()" class="px-6 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50 shadow-sm transition">
            <i class="fa-solid fa-print mr-2"></i> Print Pass
        </button>
    </div>

</div>
<script src="/js/qrious.min.js"></script>
<script>
    (function() {
        var qr = new QRious({
            element: document.getElementById('qr-code'),
            value: '{{ $qrToken->nonce }}',
            size: 200,
            level: 'H',
            foreground: '#0f172a'
        });
    })();

    function timer(expiryDate) {
        return {
            expiry: new Date(expiryDate).getTime(),
            timeDisplay: '',
            interval: null,
            start() {
                this.update();
                this.interval = setInterval(() => {
                    this.update();
                }, 1000);
            },
            update() {
                const now = new Date().getTime();
                const distance = this.expiry - now;

                if (distance < 0) {
                    this.timeDisplay = "EXPIRED";
                    clearInterval(this.interval);
                    return;
                }

                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                this.timeDisplay =
                    (minutes < 10 ? "0" + minutes : minutes) + ":" +
                    (seconds < 10 ? "0" + seconds : seconds);
            }
        }
    }
</script>

@endsection
