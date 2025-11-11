<?php

namespace App\Http\Controllers;

use App\Models\Port;
use App\Models\VesselClass;
use App\Models\WaterBody;
use App\Services\MaritimeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class QuoteController extends Controller
{
    protected $maritimeService;

    public function __construct(MaritimeCalculationService $maritimeService)
    {
        $this->maritimeService = $maritimeService;
    }

    /**
     * Show quote request form.
     */
    public function index()
    {
        return view('quote');
    }

    /**
     * Get quote for route.
     */
    public function getQuote(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pol' => 'required|string|max:255',
            'pod' => 'required|string|max:255',
            'vessel_class' => 'required|string|max:255',
            'cargo_quantity' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $quote = app(\App\Services\MarketDataService::class)->getQuoteForRoute(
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
