<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OrnotAttendence')</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-gray-50 antialiased">

    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden flex w-full max-w-4xl h-[600px]">
            <div class="hidden md:flex md:w-1/2 bg-indigo-600 items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center opacity-50"
                    style="background-image: url('https://images.unsplash.com/photo-1497215728101-856f4ea42174?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-blue-800 opacity-90"></div>

                <div class="relative z-10 p-10 text-white">
                    <h2 class="text-4xl font-bold mb-4">OrnotAttendence</h2>
                    <p class="text-indigo-100 text-lg leading-relaxed">
                        Modern attendance and payroll management system.
                    </p>
                    <div class="mt-8 flex space-x-2">
                        <div class="w-12 h-1.5 bg-white rounded-full"></div>
                        <div class="w-3 h-1.5 bg-indigo-300 rounded-full"></div>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center relative overflow-y-auto">
                <div class="md:hidden mb-6 text-center">
                    <h1 class="text-2xl font-bold text-indigo-600">OrnotAttendence</h1>
                </div>
                @yield('content')
                <div class="mt-8 text-center text-sm text-gray-400">
                    &copy; {{ date('Y') }} Ornot Group.
                </div>
            </div>
        </div>
    </div>
</body>

</html>
