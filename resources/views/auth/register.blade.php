<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - TDFX</title>
    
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
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-tdfx-green-100">
                    <i class="fas fa-user-plus text-tdfx-green-600 text-2xl"></i>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Create your account
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Or
                    <a href="{{ route('login') }}" class="font-medium text-tdfx-green-600 hover:text-tdfx-green-500">
                        sign in to your existing account
                    </a>
                </p>
            </div>
            
            <form class="mt-8 space-y-6" method="POST" action="{{ route('register') }}">
                @csrf
                @if(!empty($ref))
                    <input type="hidden" name="ref" value="{{ $ref }}">
                @endif
                @if(!empty($side))
                    <input type="hidden" name="side" value="{{ $side }}">
                @endif
                
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input id="name" name="name" type="text" autocomplete="name" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('name') border-red-300 @enderror"
                               placeholder="Enter your full name" value="{{ old('name') }}">
                    </div>
                    
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                        <input id="username" name="username" type="text" autocomplete="username" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('username') border-red-300 @enderror"
                               placeholder="Choose a username" value="{{ old('username') }}">
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input id="email" name="email" type="email" autocomplete="email" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('email') border-red-300 @enderror"
                               placeholder="Enter your email" value="{{ old('email') }}">
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number (Optional)</label>
                        <input id="phone" name="phone" type="tel" autocomplete="tel" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('phone') border-red-300 @enderror"
                               placeholder="Enter your phone number" value="{{ old('phone') }}">
                    </div>
                    
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-700">Country (Optional)</label>
                        <input id="country" name="country" type="text" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('country') border-red-300 @enderror"
                               placeholder="Enter your country" value="{{ old('country') }}">
                    </div>
                    
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700">City (Optional)</label>
                        <input id="city" name="city" type="text" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('city') border-red-300 @enderror"
                               placeholder="Enter your city" value="{{ old('city') }}">
                    </div>
                    
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Address (Optional)</label>
                        <textarea id="address" name="address" rows="2" 
                                  class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('address') border-red-300 @enderror"
                                  placeholder="Enter your address">{{ old('address') }}</textarea>
                    </div>
                    
                    <div>
                        <label for="referral_code" class="block text-sm font-medium text-gray-700">Referral Code (Optional)</label>
                        <input id="referral_code" name="referral_code" type="text" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('referral_code') border-red-300 @enderror"
                               placeholder="Enter referral code if you have one" value="{{ old('referral_code', $ref ?? '') }}">
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('password') border-red-300 @enderror"
                               placeholder="Create a password">
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm @error('password_confirmation') border-red-300 @enderror"
                               placeholder="Confirm your password">
                    </div>
                </div>

                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-user-plus text-tdfx-green-500 group-hover:text-tdfx-green-400"></i>
                        </span>
                        Create Account
                    </button>
                </div>
                
                <div class="text-center">
                    <p class="text-xs text-gray-500">
                        By creating an account, you agree to our 
                        <a href="#" class="text-tdfx-green-600 hover:text-tdfx-green-500">Terms of Service</a> 
                        and 
                        <a href="#" class="text-tdfx-green-600 hover:text-tdfx-green-500">Privacy Policy</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
