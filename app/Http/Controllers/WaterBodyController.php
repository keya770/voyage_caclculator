<?php

namespace App\Http\Controllers;

use App\Models\WaterBody;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WaterBodyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $waterBodies = $user->waterBodies()->latest()->paginate(20);

        return view('water-bodies.index', compact('waterBodies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('water-bodies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:Ocean,Sea,Gulf,Bay,Strait,Canal',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'coordinates' => 'nullable|array',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        
        $waterBody = $user->waterBodies()->create([
            'name' => $request->name,
            'type' => $request->type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'coordinates' => $request->coordinates,
            'description' => $request->description,
        ]);

        return redirect()->route('water-bodies.show', $waterBody)
            ->with('success', 'Water body added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(WaterBody $waterBody)
    {
        $this->authorize('view', $waterBody);
        
        return view('water-bodies.show', compact('waterBody'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WaterBody $waterBody)
    {
        $this->authorize('update', $waterBody);
        
        return view('water-bodies.edit', compact('waterBody'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WaterBody $waterBody)
    {
        $this->authorize('update', $waterBody);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:Ocean,Sea,Gulf,Bay,Strait,Canal',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'coordinates' => 'nullable|array',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $waterBody->update([
            'name' => $request->name,
            'type' => $request->type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'coordinates' => $request->coordinates,
            'description' => $request->description,
        ]);

        return redirect()->route('water-bodies.show', $waterBody)
            ->with('success', 'Water body updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WaterBody $waterBody)
    {
        $this->authorize('delete', $waterBody);
        
        $waterBody->delete();

        return redirect()->route('water-bodies.index')
            ->with('success', 'Water body deleted successfully!');
    }
}
