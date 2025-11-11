<?php

namespace App\Http\Controllers;

use App\Models\VesselClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VesselClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $vesselClasses = $user->vesselClasses()->latest()->paginate(20);

        return view('vessel-classes.index', compact('vesselClasses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vessel-classes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|in:Dry Bulk,Tankers,Containers,General Cargo,Offshore',
            'size_range' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_speed_kn' => 'required|numeric|min:0|max:50',
            'dwt' => 'nullable|integer|min:0',
            'teu' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        
        $vesselClass = $user->vesselClasses()->create([
            'name' => $request->name,
            'category' => $request->category,
            'size_range' => $request->size_range,
            'description' => $request->description,
            'default_speed_kn' => $request->default_speed_kn,
            'dwt' => $request->dwt,
            'teu' => $request->teu,
        ]);

        return redirect()->route('vessel-classes.show', $vesselClass)
            ->with('success', 'Vessel class added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(VesselClass $vesselClass)
    {
        $this->authorize('view', $vesselClass);
        
        return view('vessel-classes.show', compact('vesselClass'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VesselClass $vesselClass)
    {
        $this->authorize('update', $vesselClass);
        
        return view('vessel-classes.edit', compact('vesselClass'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VesselClass $vesselClass)
    {
        $this->authorize('update', $vesselClass);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|in:Dry Bulk,Tankers,Containers,General Cargo,Offshore',
            'size_range' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_speed_kn' => 'required|numeric|min:0|max:50',
            'dwt' => 'nullable|integer|min:0',
            'teu' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $vesselClass->update([
            'name' => $request->name,
            'category' => $request->category,
            'size_range' => $request->size_range,
            'description' => $request->description,
            'default_speed_kn' => $request->default_speed_kn,
            'dwt' => $request->dwt,
            'teu' => $request->teu,
        ]);

        return redirect()->route('vessel-classes.show', $vesselClass)
            ->with('success', 'Vessel class updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VesselClass $vesselClass)
    {
        $this->authorize('delete', $vesselClass);
        
        $vesselClass->delete();

        return redirect()->route('vessel-classes.index')
            ->with('success', 'Vessel class deleted successfully!');
    }
}
