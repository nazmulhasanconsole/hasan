<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteSettings['site_title'] ?? 'TDFX - Advanced Investment System' }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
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
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-tdfx-green-600">TDFX</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-tdfx-green-600 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                    <a href="#schemas" class="text-gray-700 hover:text-tdfx-green-600 px-3 py-2 rounded-md text-sm font-medium">Investment Plans</a>
                    <a href="#about" class="text-gray-700 hover:text-tdfx-green-600 px-3 py-2 rounded-md text-sm font-medium">About</a>
                    <a href="#contact" class="text-gray-700 hover:text-tdfx-green-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
                    @guest
                        <a href="{{ route('login') }}" class="bg-tdfx-green-600 hover:bg-tdfx-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium">Register</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="bg-tdfx-green-600 hover:bg-tdfx-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">Dashboard</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-tdfx-green-600 to-tdfx-green-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Advanced Investment System
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-tdfx-green-100">
                    Maximize your returns with our cutting-edge investment platform
                </p>
                <div class="space-x-4">
                    @guest
                        <a href="{{ route('register') }}" class="bg-white text-tdfx-green-600 hover:bg-gray-100 px-8 py-3 rounded-lg text-lg font-semibold inline-block">
                            Get Started
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="bg-white text-tdfx-green-600 hover:bg-gray-100 px-8 py-3 rounded-lg text-lg font-semibold inline-block">
                            Go to Dashboard
                        </a>
                    @endguest
                    <a href="#schemas" class="border-2 border-white text-white hover:bg-white hover:text-tdfx-green-600 px-8 py-3 rounded-lg text-lg font-semibold inline-block">
                        View Plans
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Investment Plans -->
    <section id="schemas" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Featured Investment Plans</h2>
                <p class="text-lg text-gray-600">Choose from our carefully crafted investment strategies</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($featuredSchemas as $schema)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                    <div class="p-6">
                        <div class="text-center mb-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $schema->name }}</h3>
                            <p class="text-gray-600 text-sm">{{ $schema->description }}</p>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Min Investment:</span>
                                <span class="font-semibold">${{ number_format($schema->min_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Max Investment:</span>
                                <span class="font-semibold">${{ number_format($schema->max_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Daily Return:</span>
                                <span class="font-semibold text-tdfx-green-600">{{ $schema->return_amount }}%</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Return:</span>
                                <span class="font-semibold text-tdfx-green-600">{{ $schema->total_return_percentage }}%</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">{{ $schema->duration_hours / 24 }} Days</span>
                            </div>
                        </div>
                        
                        @guest
                            <a href="{{ route('register') }}" class="w-full bg-tdfx-green-600 hover:bg-tdfx-green-700 text-white py-2 px-4 rounded-lg text-center font-medium block">
                                Invest Now
                            </a>
                        @else
                            <a href="{{ route('user.schemas.show', $schema) }}" class="w-full bg-tdfx-green-600 hover:bg-tdfx-green-700 text-white py-2 px-4 rounded-lg text-center font-medium block">
                                Invest Now
                            </a>
                        @endguest
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">No investment plans available at the moment.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Why Choose TDFX?</h2>
                <p class="text-lg text-gray-600">Discover the advantages of our investment platform</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-tdfx-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-tdfx-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Secure & Reliable</h3>
                    <p class="text-gray-600">Your investments are protected with bank-level security measures</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-tdfx-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-tdfx-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">High Returns</h3>
                    <p class="text-gray-600">Earn competitive returns with our proven investment strategies</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-tdfx-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-tdfx-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">24/7 Support</h3>
                    <p class="text-gray-600">Round-the-clock customer support to assist you anytime</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">About TDFX</h2>
                    <p class="text-lg text-gray-600 mb-4">
                        TDFX is a leading investment platform that provides individuals with access to high-yield investment opportunities. 
                        Our mission is to democratize investment access and help people grow their wealth through innovative financial solutions.
                    </p>
                    <p class="text-lg text-gray-600 mb-6">
                        With years of experience in the financial markets, we've developed strategies that maximize returns while managing risk. 
                        Our platform is designed to be user-friendly, secure, and transparent.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-tdfx-green-600 mb-2">1000+</div>
                            <div class="text-gray-600">Active Investors</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-tdfx-green-600 mb-2">$10M+</div>
                            <div class="text-gray-600">Total Investments</div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-tdfx-green-100 rounded-lg p-8">
                        <i class="fas fa-chart-pie text-tdfx-green-600 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Investment Analytics</h3>
                        <p class="text-gray-600">Track your portfolio performance with real-time analytics and insights</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Get in Touch</h2>
                <p class="text-lg text-gray-600">Have questions? We're here to help</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-tdfx-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-tdfx-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Email</h3>
                    <p class="text-gray-600">{{ $siteSettings['site_email'] ?? 'support@tdfx.com' }}</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-tdfx-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-tdfx-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Phone</h3>
                    <p class="text-gray-600">{{ $siteSettings['site_phone'] ?? '+1 (555) 123-4567' }}</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-tdfx-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-tdfx-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Address</h3>
                    <p class="text-gray-600">{{ $siteSettings['site_address'] ?? '123 Investment Street, Finance City' }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-tdfx-green-400 mb-4">TDFX</h3>
                    <p class="text-gray-300">
                        Advanced Investment System providing high-yield investment opportunities with security and transparency.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Home</a></li>
                        <li><a href="#schemas" class="text-gray-300 hover:text-white">Investment Plans</a></li>
                        <li><a href="#about" class="text-gray-300 hover:text-white">About</a></li>
                        <li><a href="#contact" class="text-gray-300 hover:text-white">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('terms') }}" class="text-gray-300 hover:text-white">Terms of Service</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-gray-300 hover:text-white">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-telegram text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">
                    &copy; {{ date('Y') }} TDFX. All rights reserved. | 
                    {{ $siteSettings['site_name'] ?? 'Advanced Investment System' }}
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
