@extends('layouts.app')

@section('title', 'Login - Voyage Calculator')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <i class="fas fa-anchor text-6xl text-blue-300 mb-4"></i>
            <h2 class="text-3xl font-bold text-white">Sign in to your account</h2>
            <p class="mt-2 text-sm text-white/80">
                Access your maritime intelligence platform
            </p>
        </div>
        
        <div class="glass-effect rounded-xl p-8">
            <form class="space-y-6" method="POST" action="{{ route('login') }}">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-white mb-2">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter your email"
                           value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-white mb-2">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter your password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-white/80">
                            Remember me
                        </label>
                    </div>
                </div>

                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Sign in
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-white/80">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="font-medium text-blue-300 hover:text-blue-200">
                            Sign up here
                        </a>
                    </p>
                </div>
            </form>
        </div>
        
        <!-- Demo Credentials -->
        <div class="glass-effect rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Demo Credentials</h3>
            <div class="space-y-2 text-sm text-white/80">
                <div><strong>Admin:</strong> admin@shipbroker.com / password</div>
                <div><strong>User:</strong> john@example.com / password</div>
            </div>
        </div>
    </div>
</div>
@endsection
