<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — RBIM Barangay Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-buegas-bg font-sans antialiased">
    <div class="min-h-screen flex">
        <aside class="hidden lg:flex lg:flex-col w-64 bg-gradient-to-b from-brand-900 to-brand-800 text-white shrink-0 border-r border-brand-700/30">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-brand-gold flex items-center justify-center text-brand-900 font-bold text-lg">B</div>
                    <div>
                        <h1 class="text-lg font-bold leading-tight">RBIM Portal</h1>
                        <p class="text-blue-200 text-xs">Barangay E-Services</p>
                    </div>
                </div>
                @if(auth()->user()->barangay)
                <div class="mt-3 text-xs bg-white/10 rounded-lg px-3 py-2 border border-white/10">
                    <p class="text-blue-200">Barangay</p>
                    <p class="font-semibold text-white">{{ auth()->user()->barangay->name }}</p>
                </div>
                @endif
            </div>
            <nav class="flex-1 p-4 space-y-0.5 overflow-y-auto">
                @yield('sidebar')
            </nav>
            <div class="p-4 border-t border-white/10">
                <div class="text-sm text-blue-100">{{ auth()->user()->name }}</div>
                <div class="text-xs text-blue-200/70">{{ auth()->user()->role?->name }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="text-xs text-red-300 hover:text-red-200">Sign Out</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between gap-4 shadow-sm">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">@yield('page-title')</h2>
                    @hasSection('page-subtitle')
                        <p class="text-sm text-slate-500">@yield('page-subtitle')</p>
                    @endif
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    @hasSection('header-actions')
                        @yield('header-actions')
                    @endif
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ auth()->user()->role?->name }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center font-semibold text-sm ring-2 ring-brand-gold/50">
                            {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
