<?php

namespace App\Http\Controllers;

use App\Models\FreightRate;
use App\Models\Port;
use App\Models\VesselClass;
use App\Models\WaterBody;
use App\Services\MaritimeCalculationService;
use App\Services\MarketDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FreightRateController extends Controller
{
    protected $maritimeService;
    protected $marketDataService;

    public function __construct(MaritimeCalculationService $maritimeService, MarketDataService $marketDataService)
    {
        $this->maritimeService = $maritimeService;
        $this->marketDataService = $marketDataService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $rates = $user->freightRates()
            ->with(['polPort', 'podPort', 'vesselClass'])
            ->latest()
            ->paginate(20);

        return view('freight-rates.index', compact('rates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $ports = $user->ports()->orderBy('name')->get();
        $vesselClasses = $user->vesselClasses()->orderBy('name')->get();
        $waterBodies = $user->waterBodies()->orderBy('name')->get();

        return view('freight-rates.create', compact('ports', 'vesselClasses', 'waterBodies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pol' => 'required|string|max:255',
            'pod' => 'required|string|max:255',
            'vessel_class' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'cargo_type' => 'nullable|string|max:255',
            'cargo_quantity' => 'nullable|numeric|min:0',
            'stowage_factor' => 'nullable|numeric|min:0',
            'ship_owner' => 'nullable|string|max:255',
            'charterer' => 'nullable|string|max:255',
            'laycan' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
            'market_condition' => 'required|in:High,Low,Stable',
            'date_recorded' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        
        // Get port coordinates for calculations
        $polPort = $user->ports()->where('name', $request->pol)->first();
        $podPort = $user->ports()->where('name', $request->pod)->first();

        if (!$polPort || !$podPort) {
            return redirect()->back()
                ->withErrors(['error' => 'Port coordinates not found. Please add ports first.'])
                ->withInput();
        }

        // Calculate route details
        $routeDetails = $this->maritimeService->calculateRouteDetails($polPort, $podPort);

        // Get market condition automatically if not provided
        $marketCondition = $request->market_condition;
        try {
            $quote = $this->marketDataService->getQuoteForRoute(
                $request->pol,
                $request->pod,
                $request->vessel_class,
                $request->cargo_quantity
            );
            $marketCondition = $quote['condition'];
        } catch (\Exception $e) {
            // Use manual selection if auto detection fails
        }

        $freightRate = $user->freightRates()->create([
            'pol' => $request->pol,
            'pod' => $request->pod,
            'vessel_class' => $request->vessel_class,
            'vessel_name' => $request->vessel_name,
            'rate' => $request->rate,
            'currency' => $request->currency,
            'cargo_type' => $request->cargo_type,
            'cargo_quantity' => $request->cargo_quantity,
            'stowage_factor' => $request->stowage_factor,
            'ship_owner' => $request->ship_owner,
            'charterer' => $request->charterer,
            'laycan' => $request->laycan,
            'remarks' => $request->remarks,
            'distance' => $routeDetails['distance'],
            'transit_time' => $routeDetails['transit_time'],
            'water_bodies' => $routeDetails['water_bodies'],
            'market_condition' => $marketCondition,
            'date_recorded' => $request->date_recorded,
        ]);

        return redirect()->route('freight-rates.show', $freightRate)
            ->with('success', 'Freight rate recorded successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(FreightRate $freightRate)
    {
        $this->authorize('view', $freightRate);
        
        $freightRate->load(['polPort', 'podPort', 'vesselClass']);
        
        return view('freight-rates.show', compact('freightRate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FreightRate $freightRate)
    {
        $this->authorize('update', $freightRate);
        
        $user = Auth::user();
        $ports = $user->ports()->orderBy('name')->get();
        $vesselClasses = $user->vesselClasses()->orderBy('name')->get();
        $waterBodies = $user->waterBodies()->orderBy('name')->get();

        return view('freight-rates.edit', compact('freightRate', 'ports', 'vesselClasses', 'waterBodies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FreightRate $freightRate)
    {
        $this->authorize('update', $freightRate);

        $validator = Validator::make($request->all(), [
            'pol' => 'required|string|max:255',
            'pod' => 'required|string|max:255',
            'vessel_class' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'cargo_type' => 'nullable|string|max:255',
            'cargo_quantity' => 'nullable|numeric|min:0',
            'stowage_factor' => 'nullable|numeric|min:0',
            'ship_owner' => 'nullable|string|max:255',
            'charterer' => 'nullable|string|max:255',
            'laycan' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
            'market_condition' => 'required|in:High,Low,Stable',
            'date_recorded' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        
        // Recalculate route details if ports changed
        if ($request->pol !== $freightRate->pol || $request->pod !== $freightRate->pod) {
            $polPort = $user->ports()->where('name', $request->pol)->first();
            $podPort = $user->ports()->where('name', $request->pod)->first();

            if ($polPort && $podPort) {
                $routeDetails = $this->maritimeService->calculateRouteDetails($polPort, $podPort);
                
                $freightRate->update([
                    'distance' => $routeDetails['distance'],
                    'transit_time' => $routeDetails['transit_time'],
                    'water_bodies' => $routeDetails['water_bodies'],
                ]);
            }
        }

        $freightRate->update($request->only([
            'pol', 'pod', 'vessel_class', 'vessel_name', 'rate', 'currency',
            'cargo_type', 'cargo_quantity', 'stowage_factor', 'ship_owner',
            'charterer', 'laycan', 'remarks', 'market_condition', 'date_recorded'
        ]));

        return redirect()->route('freight-rates.show', $freightRate)
            ->with('success', 'Freight rate updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FreightRate $freightRate)
    {
        $this->authorize('delete', $freightRate);
        
        $freightRate->delete();

        return redirect()->route('freight-rates.index')
            ->with('success', 'Freight rate deleted successfully!');
    }

    /**
     * Get quote for route.
     */
    public function getQuote(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pol' => 'required|string',
            'pod' => 'required|string',
            'vessel_class' => 'required|string',
            'cargo_quantity' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $quote = $this->marketDataService->getQuoteForRoute(
                $request->pol,
                $request->pod,
                $request->vessel_class,
                $request->cargo_quantity
            );

            return response()->json($quote);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to generate quote'], 500);
        }
    }
}
