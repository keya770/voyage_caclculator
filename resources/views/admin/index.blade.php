@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center py-8">
        <h1 class="text-4xl font-bold text-white mb-4">Admin Panel</h1>
        <p class="text-xl text-white/80">Manage ports, vessels, and platform settings</p>
    </div>

    <!-- Admin Navigation -->
    <div class="bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 mb-8">
        <div class="border-b border-white/20">
            <nav class="flex space-x-8 px-6" aria-label="Admin Tabs">
                <a href="{{ route('admin') }}" class="py-4 px-1 border-b-2 border-red-400 font-medium text-sm text-red-400">
                    <i class="fas fa-tachometer-alt mr-2"></i>Overview
                </a>
                <a href="{{ route('admin.ports') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-anchor mr-2"></i>Ports
                </a>
                <a href="{{ route('admin.vessels') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-ship mr-2"></i>Vessels
                </a>
                <a href="{{ route('admin.water-bodies') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-water mr-2"></i>Water Bodies
                </a>
                <a href="{{ route('admin.users') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-users mr-2"></i>Users
                </a>
                <a href="{{ route('admin.statistics') }}" class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/80 hover:text-white">
                    <i class="fas fa-chart-bar mr-2"></i>Statistics
                </a>
            </nav>
        </div>

        <div class="p-6">
            <!-- Overview Content -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white/5 rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm">Total Users</p>
                            <p class="text-3xl font-bold text-white">{{ \App\Models\User::count() }}</p>
                        </div>
                        <i class="fas fa-users text-2xl text-red-400"></i>
                    </div>
                </div>
                
                <div class="bg-white/5 rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm">Total Ports</p>
                            <p class="text-3xl font-bold text-white">{{ \App\Models\Port::count() }}</p>
                        </div>
                        <i class="fas fa-anchor text-2xl text-green-400"></i>
                    </div>
                </div>
                
                <div class="bg-white/5 rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm">Vessel Classes</p>
                            <p class="text-3xl font-bold text-white">{{ \App\Models\VesselClass::count() }}</p>
                        </div>
                        <i class="fas fa-ship text-2xl text-yellow-400"></i>
                    </div>
                </div>
                
                <div class="bg-white/5 rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm">Freight Rates</p>
                            <p class="text-3xl font-bold text-white">{{ \App\Models\FreightRate::count() }}</p>
                        </div>
                        <i class="fas fa-chart-line text-2xl text-purple-400"></i>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white mb-4">Recent Activity</h2>
                <div class="bg-white/5 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/10">
                            <thead class="bg-white/5">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Action</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Details</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white/80 uppercase tracking-wider">Time</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white/5 divide-y divide-white/10">
                                @forelse(\App\Models\FreightRate::with('user')->latest()->limit(10)->get() as $rate)
                                <tr class="hover:bg-white/10">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        {{ $rate->user->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/80">
                                        Added Freight Rate
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/80">
                                        {{ $rate->pol }} → {{ $rate->pod }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/80">
                                        {{ $rate->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-white/80">
                                        No recent activity
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('admin.ports') }}" class="bg-blue-500/20 hover:bg-blue-500/30 border border-blue-400/30 rounded-lg p-6 text-center transition-colors">
                    <i class="fas fa-anchor text-3xl text-blue-300 mb-4"></i>
                    <h3 class="text-lg font-semibold text-white mb-2">Manage Ports</h3>
                    <p class="text-white/80 text-sm">Add, edit, and organize port data</p>
                </a>
                
                <a href="{{ route('admin.vessels') }}" class="bg-green-500/20 hover:bg-green-500/30 border border-green-400/30 rounded-lg p-6 text-center transition-colors">
                    <i class="fas fa-ship text-3xl text-green-300 mb-4"></i>
                    <h3 class="text-lg font-semibold text-white mb-2">Manage Vessels</h3>
                    <p class="text-white/80 text-sm">Configure vessel classes and specifications</p>
                </a>
                
                <a href="{{ route('admin.users') }}" class="bg-purple-500/20 hover:bg-purple-500/30 border border-purple-400/30 rounded-lg p-6 text-center transition-colors">
                    <i class="fas fa-users text-3xl text-purple-300 mb-4"></i>
                    <h3 class="text-lg font-semibold text-white mb-2">Manage Users</h3>
                    <p class="text-white/80 text-sm">User accounts and permissions</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
