@extends('layout.scan')

@section('title', 'Attendance Scanner Qr')

@section('content')

<script src="{{ asset('js/html5-qrcode.min.js') }}" type="text/javascript"></script>

<div id="kiosk-app"
     x-data="{ 
        scanStatus: 'ready', 
        message: 'Point the Employee QR Code to the scanner.', 
        userName: '', 
        userNik: '', 
        scanType: '', 
        currentTime: '',
        currentDate: '',
        handleUpdate(detail) {
            this.scanStatus = detail.status;
            this.message = detail.message;
            this.scanType = detail.type || '';
            
            if (detail.status === 'success') {
                this.userName = detail.user_name;
                this.userNik = detail.user_nik;
            } else if (detail.status === 'ready') {
                this.userName = '';
                this.userNik = '';
            }
        }
     }" 
     @scan-update.window="handleUpdate($event.detail)"
     x-init="
        setInterval(() => { 
            const now = new Date();
            currentTime = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            currentDate = now.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' });
        }, 1000);
     ">
    
    <div x-show="scanStatus === 'success' || scanStatus === 'error'" 
        x-transition:enter="transition ease-out duration-300 transform" 
        x-transition:enter-start="opacity-0 scale-90" 
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-600 transform" 
        x-transition:leave-end="opacity-0 scale-90"
        class="fixed inset-0 z-50 bg-slate-900/95 backdrop-blur-sm flex items-center justify-center text-white px-4"
        style="display: none;">
        
        <div class="bg-white text-slate-800 rounded-[2rem] p-8 md:p-10 text-center shadow-2xl w-full max-w-md border-4"
             :class="scanStatus === 'success' ? 'border-green-500' : 'border-red-500'">
            
            <div class="mx-auto w-20 h-20 rounded-full flex items-center justify-center mb-6 transition-colors duration-300"
                 :class="scanStatus === 'success' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'">
                <i class="fa-solid text-4xl" 
                   :class="scanStatus === 'success' ? 'fa-check' : 'fa-xmark'"></i>
            </div>

            <h2 class="text-2xl md:text-3xl font-extrabold mb-2 tracking-tight" 
                :class="scanStatus === 'success' ? 'text-green-700' : 'text-red-700'"
                x-text="scanStatus === 'success' ? (scanType === 'in' ? 'CLOCK IN SUCCESS!' : 'CLOCK OUT SUCCESS!') : 'SCAN FAILED'">
            </h2>

            <p class="text-lg text-slate-600 mb-6" x-text="message"></p>
            
            <template x-if="scanStatus === 'success'">
                <div class="bg-slate-50 rounded-2xl border-2 border-slate-200 p-6 text-left">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Employee Name</p>
                    <h3 class="text-xl md:text-2xl font-bold text-slate-800 mb-3" x-text="userName"></h3>
                    
                    <div class="flex justify-between items-center border-t border-slate-200 pt-3">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">NIK</p>
                            <p class="font-mono text-slate-700 font-bold" x-text="userNik"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-slate-400 uppercase">Time</p>
                            <p class="font-mono text-slate-700 font-bold" x-text="currentTime"></p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>


    <div class="fixed inset-0 flex flex-col bg-slate-100">

        <header class="hidden md:flex justify-between items-center bg-white p-4 shadow-md text-slate-800 z-20">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></div>
                <h1 class="text-lg font-bold tracking-wider">OrnotAttendence</h1>
            </div>
            <div class="text-right">
                <span class="block text-xl font-bold font-mono" x-text="currentTime">--:--:--</span>
                <span class="block text-xs text-slate-500" x-text="currentDate">...</span>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center bg-slate-900 relative overflow-hidden">
            
            <div class="w-full h-full md:w-auto md:h-auto p-0 md:p-6 flex flex-col items-center justify-center relative">
                
                <div class="relative w-full max-w-lg aspect-square md:aspect-auto md:h-[500px] md:rounded-3xl overflow-hidden shadow-2xl bg-black border-0 md:border-4 border-slate-700">
                    
                    <div id="reader" class="w-full h-full"></div>

                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-10">
                        <div class="w-[70%] aspect-square border-4 border-white/30 rounded-3xl relative">
                            <div class="absolute top-0 left-0 w-full h-1 bg-violet-500/80 shadow-[0_0_20px_rgba(139,92,246,1)] animate-[scan_2s_infinite]"></div>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-lg font-medium text-slate-400 animate-pulse hidden md:block" x-text="message"></p>
            </div>
        </main>
        
        <footer :class="{
            'bg-green-600': scanStatus === 'success',
            'bg-red-600': scanStatus === 'error',
            'bg-yellow-500': scanStatus === 'processing',
            'bg-slate-900': scanStatus === 'ready'
        }"
        class="w-full h-20 md:h-24 text-white p-4 shadow-[0_-4px_20px_rgba(0,0,0,0.3)] flex items-center justify-between transform transition-colors duration-300 z-30">
            
            <div class="flex items-center gap-4 pl-2">
                <i class="fa-solid text-2xl md:text-3xl" :class="{
                    'fa-qrcode': scanStatus === 'ready',
                    'fa-spinner fa-spin': scanStatus === 'processing',
                    'fa-check': scanStatus === 'success',
                    'fa-xmark': scanStatus === 'error'
                }"></i>
                <span class="text-lg md:text-xl font-bold tracking-widest" 
                      x-text="scanStatus === 'ready' ? 'READY' : (scanStatus === 'processing' ? 'PROCESSING...' : (scanStatus === 'success' ? 'SUCCESS' : 'ERROR'))">
                </span>
            </div>

            <div class="text-right md:hidden">
                <span class="block text-sm font-mono font-bold" x-text="currentTime"></span>
            </div>
        </footer>
    </div>
</div>

<style>
    /* Force the video element to cover the container responsibly */
    #reader video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        border-radius: inherit;
    }
    /* Hide the library's default start/stop buttons if they appear */
    #reader__dashboard_section_csr span, 
    #reader__dashboard_section_swaplink {
        display: none !important;
    }
</style>

<script>
    const SCANNER_ID = "reader";
    const CSRF_SELECTOR = 'meta[name="csrf-token"]';
    let isProcessing = false; 
    let html5QrcodeScanner;

    function notifyAlpine(data) {
        window.dispatchEvent(new CustomEvent('scan-update', { detail: data }));
    }

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return; 
        isProcessing = true; 
        notifyAlpine({ status: 'processing', message: 'Verifying token...' });

        const csrfMeta = document.querySelector(CSRF_SELECTOR);
        if(!csrfMeta) return;
        
        const token = csrfMeta.getAttribute('content');
        let payload = { nonce: decodedText, lat: 0, lng: 0 };

        fetch('{{ route("kiosk.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            notifyAlpine(data);
        })
        .catch(error => {
            console.error(error);
            notifyAlpine({ status: 'error', message: 'Connection failed.' });
        })
        .finally(() => {
            setTimeout(() => {
                isProcessing = false;
                notifyAlpine({ status: 'ready', message: 'Point the Employee QR Code to the scanner.' });
            }, 3000);
        });
    }

    function startScanner() {
        // Use 'Html5Qrcode' class directly for better custom control if needed, 
        // but Scanner class is easier for auto-ui.
        html5QrcodeScanner = new Html5QrcodeScanner(
            SCANNER_ID, 
            { 
                fps: 10, 
                qrbox: {width: 250, height: 250},
                aspectRatio: 1.0 // Force square aspect ratio for better fit
            },
            false
        );
        html5QrcodeScanner.render(onScanSuccess, (error) => {});
    }

    document.addEventListener('DOMContentLoaded', startScanner);
</script>

@endsection