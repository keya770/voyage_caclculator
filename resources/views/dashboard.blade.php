@extends('layouts.app')

@section('title', 'Dashboard - Voyage Calculator')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center py-8">
        <h1 class="text-4xl font-bold text-white mb-4">
            Welcome Back, {{ Auth::user()->name }}
        </h1>
        <p class="text-xl text-white/80">Professional maritime intelligence platform for ship brokers</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="glass-effect rounded-xl p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Total Rates</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_rates']) }}</p>
                </div>
                <i class="fas fa-chart-line text-2xl text-red-400"></i>
            </div>
        </div>
        
        <div class="glass-effect rounded-xl p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Ports</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_ports']) }}</p>
                </div>
                <i class="fas fa-anchor text-2xl text-green-400"></i>
            </div>
        </div>
        
        <div class="glass-effect rounded-xl p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Vessel Classes</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_vessels']) }}</p>
                </div>
                <i class="fas fa-ship text-2xl text-yellow-400"></i>
            </div>
        </div>
        
        <div class="glass-effect rounded-xl p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Avg Rate</p>
                    <p class="text-3xl font-bold text-white">${{ number_format($stats['average_rate']) }}</p>
                </div>
                <i class="fas fa-dollar-sign text-2xl text-purple-400"></i>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="glass-effect rounded-xl overflow-hidden">
        <div class="border-b border-white/20">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <a href="{{ route('dashboard') }}" class="py-4 px-1 border-b-2 border-red-400 font-medium text-sm text-red-400">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="{{ route('analytics') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-chart-bar mr-2"></i>Analytics
                </a>
                <a href="{{ route('quote') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-calculator mr-2"></i>Get Quote
                </a>
                <a href="{{ route('route-visualization') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-route mr-2"></i>Route Map
                </a>
                <a href="{{ route('freight-rates.create') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-plus mr-2"></i>Add Rate
                </a>
                @if(Auth::user()->username === 'admin')
                <a href="{{ route('admin') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-cog mr-2"></i>Admin
                </a>
                @endif
            </nav>
        </div>

        <div class="p-6">
            <!-- Recent Rates -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white mb-4">Recent Freight Rates</h2>
                <div class="bg-white/5 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/10">
                            <thead class="bg-white/5">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Route</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Vessel</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Rate</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Market</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white/5 divide-y divide-white/10">
                                @forelse($recentRates as $rate)
                                <tr class="hover:bg-white/10">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        {{ $rate->pol }} → {{ $rate->pod }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/80">
                                        {{ $rate->vessel_class }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        ${{ number_format($rate->rate) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full
                                            @if($rate->market_condition === 'High') bg-green-100 text-green-800
                                            @elseif($rate->market_condition === 'Low') bg-red-100 text-red-800
                                            @else bg-yellow-100 text-yellow-800
                                            @endif">
                                            {{ $rate->market_condition }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/80">
                                        {{ $rate->date_recorded->format('M d, Y') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-white/80">
                                        No freight rates recorded yet. 
                                        <a href="{{ route('freight-rates.create') }}" class="text-blue-300 hover:text-blue-200">Add your first rate</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Market Data -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white mb-4">Current Market Data</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($marketData as $data)
                    <div class="bg-white/5 rounded-lg p-4 border border-white/10">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm font-medium text-white">{{ $data['segment'] }}</h3>
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @if($data['condition'] === 'High') bg-green-100 text-green-800
                                @elseif($data['condition'] === 'Low') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ $data['condition'] }}
                            </span>
                        </div>
                        <p class="text-xs text-white/80 mb-1">{{ $data['vessel_size'] }}</p>
                        <p class="text-xs text-white/80 mb-2">{{ $data['route'] }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-white">${{ number_format($data['rate']) }}</span>
                            <span class="text-xs {{ $data['change_percent'] >= 0 ? 'text-green-400' : 'text-red-400' }}">
                                {{ $data['change_percent'] >= 0 ? '+' : '' }}{{ number_format($data['change_percent'], 1) }}%
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center text-white/80 py-8">
                        <i class="fas fa-chart-line text-4xl mb-4"></i>
                        <p>No market data available</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('freight-rates.create') }}" class="bg-red-500/20 hover:bg-red-500/30 border border-red-400/30 rounded-lg p-6 text-center transition-all duration-300 card-hover">
                    <i class="fas fa-plus text-3xl text-red-400 mb-4"></i>
                    <h3 class="text-lg font-semibold text-white mb-2">Add Freight Rate</h3>
                    <p class="text-white/80 text-sm">Record a new freight rate with route analysis</p>
                </a>
                
                <a href="{{ route('quote') }}" class="bg-green-500/20 hover:bg-green-500/30 border border-green-400/30 rounded-lg p-6 text-center transition-all duration-300 card-hover">
                    <i class="fas fa-calculator text-3xl text-green-400 mb-4"></i>
                    <h3 class="text-lg font-semibold text-white mb-2">Get Quote</h3>
                    <p class="text-white/80 text-sm">Request market-based freight quotes</p>
                </a>
                
                <a href="{{ route('analytics') }}" class="bg-yellow-500/20 hover:bg-yellow-500/30 border border-yellow-400/30 rounded-lg p-6 text-center transition-all duration-300 card-hover">
                    <i class="fas fa-chart-bar text-3xl text-yellow-400 mb-4"></i>
                    <h3 class="text-lg font-semibold text-white mb-2">View Analytics</h3>
                    <p class="text-white/80 text-sm">Analyze market trends and performance</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection