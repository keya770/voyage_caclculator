<?php

namespace App\Http\Controllers;

use App\Models\Port;
use App\Models\VesselClass;
use App\Models\WaterBody;
use App\Services\MaritimeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PortController extends Controller
{
    protected $maritimeService;

    public function __construct(MaritimeCalculationService $maritimeService)
    {
        $this->maritimeService = $maritimeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $ports = $user->ports()->latest()->paginate(20);

        return view('ports.index', compact('ports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'type' => 'required|in:Port,Terminal,Anchorage',
            'major_port' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        
        $port = $user->ports()->create([
            'name' => $request->name,
            'country' => $request->country,
            'region' => $request->region,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'type' => $request->type,
            'major_port' => $request->boolean('major_port'),
        ]);

        return redirect()->route('ports.show', $port)
            ->with('success', 'Port added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Port $port)
    {
        $this->authorize('view', $port);
        
        return view('ports.show', compact('port'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Port $port)
    {
        $this->authorize('update', $port);
        
        return view('ports.edit', compact('port'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Port $port)
    {
        $this->authorize('update', $port);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'type' => 'required|in:Port,Terminal,Anchorage',
            'major_port' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $port->update([
            'name' => $request->name,
            'country' => $request->country,
            'region' => $request->region,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'type' => $request->type,
            'major_port' => $request->boolean('major_port'),
        ]);

        return redirect()->route('ports.show', $port)
            ->with('success', 'Port updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Port $port)
    {
        $this->authorize('delete', $port);
        
        $port->delete();

        return redirect()->route('ports.index')
            ->with('success', 'Port deleted successfully!');
    }
}
