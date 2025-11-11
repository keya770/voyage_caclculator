<?php

namespace App\Http\Controllers;

use App\Models\FreightRate;
use App\Models\Port;
use App\Models\VesselClass;
use App\Models\WaterBody;
use App\Models\MarketData;
use App\Services\MaritimeCalculationService;
use App\Services\MarketDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $maritimeService;
    protected $marketDataService;

    public function __construct(MaritimeCalculationService $maritimeService, MarketDataService $marketDataService)
    {
        $this->maritimeService = $maritimeService;
        $this->marketDataService = $marketDataService;
    }

    /**
     * Show the dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get statistics
        $stats = [
            'total_rates' => $user->freightRates()->count(),
            'total_ports' => $user->ports()->count(),
            'total_vessels' => $user->vesselClasses()->count(),
            'average_rate' => $user->freightRates()->avg('rate') ?? 0,
        ];

        // Get recent rates
        $recentRates = $user->freightRates()
            ->with(['polPort', 'podPort', 'vesselClass'])
            ->latest()
            ->limit(10)
            ->get();

        // Get market data
        $marketData = $this->marketDataService->getMarketData();

        return view('dashboard', compact('stats', 'recentRates', 'marketData'));
    }

    /**
     * Show freight rates list.
     */
    public function rates(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->freightRates()
            ->with(['polPort', 'podPort', 'vesselClass']);

        // Apply filters
        if ($request->filled('pol')) {
            $query->where('pol', 'like', '%' . $request->pol . '%');
        }

        if ($request->filled('pod')) {
            $query->where('pod', 'like', '%' . $request->pod . '%');
        }

        if ($request->filled('vessel_class')) {
            $query->where('vessel_class', 'like', '%' . $request->vessel_class . '%');
        }

        if ($request->filled('market_condition')) {
            $query->where('market_condition', $request->market_condition);
        }

        if ($request->filled('date_from')) {
            $query->where('date_recorded', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('date_recorded', '<=', $request->date_to);
        }

        $rates = $query->latest()->paginate(20);

        return view('rates.index', compact('rates'));
    }

    /**
     * Show analytics page.
     */
    public function analytics()
    {
        $user = Auth::user();
        
        // Market trends analysis
        $marketTrends = $this->getMarketTrends($user);
        
        // Top routes analysis
        $topRoutes = $this->getTopRoutes($user);
        
        // Segment performance
        $segmentPerformance = $this->getSegmentPerformance($user);

        return view('analytics', compact('marketTrends', 'topRoutes', 'segmentPerformance'));
    }

    /**
     * Get market trends data.
     */
    private function getMarketTrends($user)
    {
        $segments = ['Dry Bulk', 'Tankers', 'Containers', 'General Cargo', 'Offshore'];
        $trends = [];

        foreach ($segments as $segment) {
            $rates = $user->freightRates()
                ->whereHas('vesselClass', function ($query) use ($segment) {
                    $query->where('category', $segment);
                })
                ->recent(30)
                ->get();

            if ($rates->count() > 0) {
                $recentRates = $rates->take(ceil($rates->count() / 2));
                $olderRates = $rates->skip(ceil($rates->count() / 2));

                $avgRecentRate = $recentRates->avg('rate');
                $avgOlderRate = $olderRates->avg('rate');
                
                $change = $olderRates->count() > 0 ? 
                    (($avgRecentRate - $avgOlderRate) / $avgOlderRate) * 100 : 0;

                $trends[] = [
                    'segment' => $segment,
                    'avg_rate' => $avgRecentRate,
                    'change' => $change,
                    'volume' => $rates->count(),
                    'routes' => $rates->groupBy(function ($rate) {
                        return $rate->pol . '-' . $rate->pod;
                    })->count(),
                ];
            }
        }

        return collect($trends)->filter(function ($trend) {
            return $trend['volume'] > 0;
        });
    }

    /**
     * Get top routes data.
     */
    private function getTopRoutes($user)
    {
        $routeGroups = $user->freightRates()
            ->selectRaw('pol, pod, COUNT(*) as frequency, AVG(rate) as avg_rate')
            ->groupBy('pol', 'pod')
            ->orderBy('frequency', 'desc')
            ->limit(10)
            ->get();

        return $routeGroups->map(function ($route) {
            return [
                'route' => $route->pol . ' → ' . $route->pod,
                'frequency' => $route->frequency,
                'avg_rate' => $route->avg_rate,
                'trend' => 'stable', // This would need more complex calculation
            ];
        });
    }

    /**
     * Get segment performance data.
     */
    private function getSegmentPerformance($user)
    {
        return $user->vesselClasses()
            ->withCount('freightRates')
            ->with(['freightRates' => function ($query) {
                $query->selectRaw('vessel_class, AVG(rate) as avg_rate')
                    ->groupBy('vessel_class');
            }])
            ->get()
            ->map(function ($vessel) {
                return [
                    'name' => $vessel->name,
                    'category' => $vessel->category,
                    'count' => $vessel->freight_rates_count,
                    'avg_rate' => $vessel->freightRates->first()->avg_rate ?? 0,
                ];
            });
    }
}
