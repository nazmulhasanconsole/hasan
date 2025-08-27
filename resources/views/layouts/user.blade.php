<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TDFX - Advanced Investment System')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Global form controls */
        input[type="text"], input[type="email"], input[type="number"], input[type="password"],
        input[type="date"], input[type="datetime-local"], input[type="time"], input[type="url"],
        body input[type="search"], body input[type="tel"], body select, body textarea, body input[type="file"],
        .form-input, .form-select, .form-textarea {
            border: 1px solid #bbf7d0 !important;
            border-radius: 0.375rem !important;
            padding: 0.5rem 0.75rem !important;
            box-shadow: 0 1px 2px rgb(16 24 40 / 0.05) !important;
            transition: box-shadow .2s, border-color .2s !important;
        }
        body input:focus, body select:focus, body textarea:focus,
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none !important;
            border-color: #22c55e !important;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2) !important;
        }

        /* Select caret */
        body select, .form-select { appearance: none !important; -webkit-appearance: none !important; -moz-appearance: none !important; padding-right: 2.5rem !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' fill='none' viewBox='0 0 24 24' stroke='%2314532d'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important; background-position: right .75rem center !important; background-size: 1rem 1rem !important; }

        /* Textarea */
        body textarea, .form-textarea { min-height: 120px !important; resize: vertical !important; }

        /* File input button */
        input[type="file"] { padding: .25rem .5rem; }
        input[type="file"]::file-selector-button { margin-right: .75rem; border: 0; background: #16a34a; color: #fff; padding: .5rem .75rem; border-radius: .375rem; cursor: pointer; }
        input[type="file"]::-webkit-file-upload-button { margin-right: .75rem; border: 0; background: #16a34a; color: #fff; padding: .5rem .75rem; border-radius: .375rem; cursor: pointer; }

        /* Buttons */
        .btn-primary { color: #fff; background-color: #16a34a; padding: .5rem 1rem; border-radius: .375rem; }
        .btn-primary:hover { background-color: #15803d; }
        .btn-secondary { color: #14532d; background-color: #dcfce7; padding: .5rem 1rem; border-radius: .375rem; }
        .btn-secondary:hover { background-color: #bbf7d0; }

        /* Inputs with leading icons */
        .relative > .absolute.left-0 + input,
        .relative > .absolute.left-0 + select,
        .relative > .absolute.left-0 + textarea { padding-left: 2.25rem !important; }

        /* Sidebar (green + gradient active/hover) */
        .sidebar-dark a { color: #fff !important; border-radius: 0.5rem; transition: background .2s, color .2s; }
        .sidebar-dark a:hover,
        .sidebar-dark .active {
            background-image: linear-gradient(to right, #16a34a, #22c55e) !important;
            background-color: transparent !important;
            color: #fff !important;
        }

        /* Ensure sidebar is scrollable on mobile */
        .sidebar-scroll { height: 100%; overflow-y: auto; -webkit-overflow-scrolling: touch; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'tdfx-green': {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="font-sans antialiased bg-gray-100">
    <!-- Mobile sidebar overlay -->
    <div id="mobile-sidebar-overlay" class="fixed inset-0 z-40 bg-black/50 hidden md:hidden"></div>

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-black sidebar-dark shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out md:translate-x-0 md:sticky md:top-0 md:h-screen md:inset-auto md:shadow-none md:flex md:flex-col">
            <div class="flex flex-col flex-grow pt-5 sidebar-scroll">
                <div class="flex items-center justify-between flex-shrink-0 px-4 pb-4">
                    <span class="text-2xl font-extrabold tracking-tight text-white">TDFX</span>
                </div>
                <!-- Profile card -->
                <div class="px-4">
                    <div class="bg-white/10 border border-white/20 rounded-xl p-4 text-white">
                        <div class="flex items-center">
                            <img class="h-12 w-12 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'User') }}&color=22c55e&background=f0fdf4" alt="">
                            <div class="ml-3">
                                <p class="text-sm font-semibold">{{ auth()->user()->name ?? 'User' }}</p>
                                <p class="text-xs opacity-80">Member</p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center space-x-2">
                            @if(!empty(auth()->user()->phone))
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', auth()->user()->phone) }}" target="_blank" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-white/10 hover:bg-white/20" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            @endif
                            <a href="mailto:{{ auth()->user()->email }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-white/10 hover:bg-white/20" title="Email">
                                <i class="fas fa-envelope"></i>
                            </a>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-white/10 hover:bg-white/20" title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex-grow flex flex-col">
                    <nav class="flex-1 px-2 space-y-1">
                        <a href="{{ Route::has('user.dashboard') ? route('user.dashboard') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Dashboard
                        </a>
                        
                        <a href="{{ Route::has('user.schemas.index') ? route('user.schemas.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.schemas.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-line mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Investment Plans
                        </a>
                        
                        <a href="{{ Route::has('user.investments.index') ? route('user.investments.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.investments.*') ? 'active' : '' }}">
                            <i class="fas fa-briefcase mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            My Investments
                        </a>
                        
                        <a href="{{ Route::has('user.deposits.index') ? route('user.deposits.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.deposits.*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-down mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Deposits
                        </a>
                        
                        <a href="{{ Route::has('user.withdrawals.index') ? route('user.withdrawals.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.withdrawals.*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-up mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Withdrawals
                        </a>
                        
                        <a href="{{ Route::has('user.transactions.index') ? route('user.transactions.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.transactions.*') ? 'active' : '' }}">
                            <i class="fas fa-history mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Transactions
                        </a>
                        
                        <a href="{{ Route::has('user.wallet.index') ? route('user.wallet.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.wallet.*') ? 'active' : '' }}">
                            <i class="fas fa-wallet mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Wallet
                        </a>
                        
                        <a href="{{ Route::has('user.kyc.index') ? route('user.kyc.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.kyc.*') ? 'active' : '' }}">
                            <i class="fas fa-id-card mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            KYC Verification
                        </a>
                        
                        <a href="{{ Route::has('user.referrals.index') ? route('user.referrals.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.referrals.*') ? 'active' : '' }}">
                            <i class="fas fa-users mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Referrals
                        </a>
                        
                        <a href="{{ Route::has('user.rankings.index') ? route('user.rankings.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.rankings.*') ? 'active' : '' }}">
                            <i class="fas fa-trophy mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Rankings
                        </a>
                        
                        <a href="{{ Route::has('user.tickets.index') ? route('user.tickets.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.tickets.*') ? 'active' : '' }}">
                            <i class="fas fa-headset mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Support
                        </a>
                        
                        <a href="{{ Route::has('user.profile.index') ? route('user.profile.index') : '#' }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('user.profile.*') ? 'active' : '' }}">
                            <i class="fas fa-user mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Profile
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <div class="bg-white/80 backdrop-blur supports-[backdrop-filter]:bg-white/60 shadow">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <!-- Mobile menu button -->
                        <button id="mobile-menu-button" type="button" class="md:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-tdfx-green-500">
                            <span class="sr-only">Open main menu</span>
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <div class="flex items-center mx-auto md:mx-0">
                            <h1 class="text-2xl font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                            <span id="current-time" class="ml-4 hidden md:inline-block text-xs text-gray-500"></span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- Notifications -->
                            <button type="button" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                <span class="sr-only">View notifications</span>
                                <i class="fas fa-bell h-6 w-6"></i>
                            </button>

                            <!-- Profile dropdown -->
                            <div class="relative">
                                <button type="button" class="max-w-xs bg-white flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&color=22c55e&background=f0fdf4" alt="">
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content area -->
            <main class="flex-1 p-6">
                <!-- Success Message -->
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Error Message -->
                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Validation Errors -->
                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-sidebar-overlay');

            function toggleMobileMenu() {
                const isOpen = !sidebar.classList.contains('-translate-x-full');
                if (isOpen) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                } else {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                }
            }

            if (mobileMenuButton) mobileMenuButton.addEventListener('click', toggleMobileMenu);
            if (overlay) overlay.addEventListener('click', toggleMobileMenu);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay && !overlay.classList.contains('hidden')) {
                    toggleMobileMenu();
                }
            });

            // Date/Time in header
            const timeEl = document.getElementById('current-time');
            function updateTime() {
                if (!timeEl) return;
                const now = new Date();
                const opts = { year: 'numeric', month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                timeEl.textContent = now.toLocaleString(undefined, opts);
            }
            updateTime();
            setInterval(updateTime, 1000);
        });
    </script>

    @stack('scripts')
</body>
</html>