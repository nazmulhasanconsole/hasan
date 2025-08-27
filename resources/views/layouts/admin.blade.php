<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TDFX - Admin Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Global form controls */
        /* Increase specificity so it overrides utility classes like border-gray-300 */
        body input[type="text"], body input[type="email"], body input[type="number"], body input[type="password"],
        body input[type="date"], body input[type="datetime-local"], body input[type="time"], body input[type="url"],
        body input[type="search"], body input[type="tel"], body select, body textarea, body input[type="file"],
        .form-input, .form-select, .form-textarea {
            border: 1px solid #bbf7d0 !important; /* tdfx-green-200 */
            border-radius: 0.375rem !important;   /* rounded-md */
            padding: 0.5rem 0.75rem !important;   /* px-3 py-2 */
            box-shadow: 0 1px 2px rgb(16 24 40 / 0.05) !important; /* shadow-sm */
            transition: box-shadow .2s, border-color .2s !important;
        }
        body input:focus, body select:focus, body textarea:focus,
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none !important;
            border-color: #22c55e !important; /* tdfx-green-500 */
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2) !important;
        }

        /* Select prettier + caret */
        body select, .form-select {
            appearance: none; -webkit-appearance: none; -moz-appearance: none !important;
            padding-right: 2.5rem !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' fill='none' viewBox='0 0 24 24' stroke='%2314532d'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important; background-position: right .75rem center !important;
            background-size: 1rem 1rem !important;
        }

        /* Textarea defaults */
        body textarea, .form-textarea { min-height: 120px !important; resize: vertical !important; }

        /* File input styling inc. "Choose File" button */
        input[type="file"] { padding: .25rem .5rem; }
        /* Inputs with leading icons inside relative containers */
        .relative > .absolute.left-0 + input,
        .relative > .absolute.left-0 + select,
        .relative > .absolute.left-0 + textarea {
            padding-left: 2.25rem !important;
        }
        input[type="file"]::file-selector-button {
            margin-right: .75rem; border: 0; background: #16a34a; color: #fff; padding: .5rem .75rem; border-radius: .375rem; cursor: pointer;
        }
        input[type="file"]::-webkit-file-upload-button { /* Safari */
            margin-right: .75rem; border: 0; background: #16a34a; color: #fff; padding: .5rem .75rem; border-radius: .375rem; cursor: pointer;
        }

        /* Buttons */
        .btn-primary { color: #fff; background-color: #16a34a; padding: .5rem 1rem; border-radius: .375rem; }
        .btn-primary:hover { background-color: #15803d; }
        .btn-secondary { color: #14532d; background-color: #dcfce7; padding: .5rem 1rem; border-radius: .375rem; }
        .btn-secondary:hover { background-color: #bbf7d0; }

        /* Sidebar (green background + gradient for hover/active) */
        .sidebar-dark { background-color: #16a34a; }
        .sidebar-dark a { color: #fff !important; border-radius: 0.5rem; transition: background .2s, color .2s; }
        .sidebar-dark a:hover,
        .sidebar-dark .active {
            background-image: linear-gradient(to right, #16a34a, #22c55e) !important;
            background-color: transparent !important;
            color: #fff !important;
        }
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
    <div id="admin-mobile-sidebar-overlay" class="fixed inset-0 z-40 bg-black/50 hidden md:hidden"></div>

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-black sidebar-dark shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out md:translate-x-0 md:sticky md:top-0 md:h-screen md:inset-auto md:shadow-none md:flex md:flex-col">
            <div class="flex flex-col flex-grow pt-5 sidebar-scroll">
                <div class="flex items-center flex-shrink-0 px-4 pb-4">
                    <span class="text-2xl font-bold text-white">TDFX Admin</span>
                </div>
                <div class="mt-5 flex-grow flex flex-col">
                    <nav class="flex-1 px-2 space-y-1">
                        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Dashboard
                        </a>
                        
                        <a href="{{ Route::has('admin.customers.index') ? route('admin.customers.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                            <i class="fas fa-users mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Customers
                        </a>
                        
                        <a href="{{ Route::has('admin.schemas.index') ? route('admin.schemas.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.schemas.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-line mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Investment Plans
                        </a>
                        
                        <a href="{{ Route::has('admin.investments.index') ? route('admin.investments.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.investments.*') ? 'active' : '' }}">
                            <i class="fas fa-briefcase mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Investments
                        </a>
                        
                        <a href="{{ Route::has('admin.deposits.index') ? route('admin.deposits.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.deposits.*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-down mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Deposits
                        </a>
                        
                        <a href="{{ Route::has('admin.withdrawals.index') ? route('admin.withdrawals.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-up mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Withdrawals
                        </a>
                        
                        <a href="{{ Route::has('admin.transactions.index') ? route('admin.transactions.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                            <i class="fas fa-history mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Transactions
                        </a>
                        
                        <a href="{{ Route::has('admin.gateways.index') ? route('admin.gateways.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.gateways.*') ? 'active' : '' }}">
                            <i class="fas fa-credit-card mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Payment Gateways
                        </a>
                        
                        <a href="{{ Route::has('admin.kyc.index') ? route('admin.kyc.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.kyc.*') ? 'active' : '' }}">
                            <i class="fas fa-id-card mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            KYC Management
                        </a>
                        
                        <a href="{{ Route::has('admin.tickets.index') ? route('admin.tickets.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                            <i class="fas fa-headset mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Support
                        </a>
                        
                        <a href="{{ Route::has('admin.referrals.index') ? route('admin.referrals.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.referrals.*') ? 'active' : '' }}">
                            <i class="fas fa-share-alt mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Referrals
                        </a>
                        
                        <a href="{{ Route::has('admin.rankings.index') ? route('admin.rankings.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.rankings.*') ? 'active' : '' }}">
                            <i class="fas fa-trophy mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Rankings & Salary
                        </a>
                        <a href="{{ Route::has('admin.rankings.approvals') ? route('admin.rankings.approvals') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.rankings.approvals*') ? 'active' : '' }}">
                            <i class="fas fa-check-double mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Ranking Approvals
                        </a>
                        
                        <a href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="fas fa-cog mr-3 inline-flex items-center justify-center flex-shrink-0 h-5 w-5"></i>
                            Settings
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <div class="bg-white shadow">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <!-- Mobile menu button -->
                            <button id="admin-mobile-menu-button" type="button" class="md:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-tdfx-green-500">
                                <span class="sr-only">Open main menu</span>
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                            <h1 class="ml-2 md:ml-0 text-2xl font-semibold text-gray-900">@yield('page-title', 'Admin Dashboard')</h1>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- User dropdown -->
                            <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=14532d&color=fff" alt="Admin">
                            <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : '#' }}">
                                @csrf
                                <button type="submit" class="text-sm text-gray-700 hover:text-gray-900">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Logout
                                </button>
                            </form>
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
            const mobileMenuButton = document.getElementById('admin-mobile-menu-button');
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-mobile-sidebar-overlay');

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
        });
    </script>

    @stack('scripts')
</body>
</html>