@extends('layouts.app')

@section('title', 'Voyage Calculator - Maritime Intelligence Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="text-center py-16">
        <div class="wave-bg rounded-2xl p-12">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">
                Transform Freight Rates into 
                <span class="text-red-400 block">Maritime Intelligence</span>
            </h1>
            <p class="text-xl text-white/90 max-w-3xl mx-auto mb-8">
                Record freight rates and visualize shipping routes on interactive maps. 
                Turn every rate entry into operational insight for ship brokers.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300">
                        <i class="fas fa-tachometer-alt mr-2"></i>Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>Get Started
                    </a>
                @endauth
                <a href="#features" class="border-2 border-green-400 text-green-400 hover:bg-green-400 hover:text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300">
                    <i class="fas fa-info-circle mr-2"></i>Learn More
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-16">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-white mb-4">Professional Maritime Tools</h2>
            <p class="text-xl text-white/80">Built for ship brokers covering all vessel types and trade routes</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="glass-effect rounded-xl p-8 hover:bg-white/20 transition-all duration-300 card-hover">
                <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-chart-line text-2xl text-red-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-4">Smart Rate Recording</h3>
                <p class="text-white/80">
                    Comprehensive freight rate database with vessel details, route information, and market conditions. 
                    Automatic distance calculations and water body detection.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="glass-effect rounded-xl p-8 hover:bg-white/20 transition-all duration-300 card-hover">
                <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-globe text-2xl text-green-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-4">Route Visualization</h3>
                <p class="text-white/80">
                    Interactive maps showing voyage routes, distances, transit times, and major waterbodies crossed. 
                    Real-time ship movement animations and route intelligence.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="glass-effect rounded-xl p-8 hover:bg-white/20 transition-all duration-300 card-hover">
                <div class="w-16 h-16 bg-yellow-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-ship text-2xl text-yellow-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-4">Maritime Expertise</h3>
                <p class="text-white/80">
                    Built for ship brokers covering dry bulk, tankers, containers, and general cargo vessels. 
                    Professional quote generation and market analysis tools.
                </p>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="py-16">
        <div class="glass-effect rounded-2xl p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-white mb-4">Platform Statistics</h2>
                <p class="text-white/80">Real-time data from our maritime intelligence platform</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2">294+</div>
                    <div class="text-white/80">Global Ports</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2">25+</div>
                    <div class="text-white/80">Vessel Classes</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2">13</div>
                    <div class="text-white/80">Water Bodies</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2">24/7</div>
                    <div class="text-white/80">Market Data</div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-16 text-center">
        <div class="glass-effect rounded-2xl p-12">
            <h2 class="text-4xl font-bold text-white mb-6">Ready to Transform Your Maritime Operations?</h2>
            <p class="text-xl text-white/80 mb-8 max-w-2xl mx-auto">
                Join ship brokers worldwide who trust our platform for freight rate intelligence and route optimization.
            </p>
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 inline-block">
                    <i class="fas fa-tachometer-alt mr-2"></i>Access Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="btn-primary text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 inline-block">
                    <i class="fas fa-user-plus mr-2"></i>Start Free Trial
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection