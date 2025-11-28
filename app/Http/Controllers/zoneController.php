<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ZoneController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $minArea = $request->input('min_area');
        $maxArea = $request->input('max_area');
    
        // Start a query builder
        $zones = Zone::query();
    
        if ($search) {
            $zones->where('zones', 'like', '%' . $search . '%');
        }
    
        if ($status) {
            $zones->where('is_active', $status);
        }
    
        // Execute the query and get the results
        $zones = $zones->get();
    
        return view('zones.index', compact('zones'));
    }

    public function create()
    {
        return view('zones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'zones' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'radius' => 'nullable|integer|min:1|max:1000',
        ]);

        Zone::create([
            'zones' => $request->zones,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius ?? 10,
            'user_id' => Auth::user()->id,
        ]);

        return redirect()->route('zones.index')->with('success', 'Zone created successfully.');
    }

    public function show($id)
    {
        $zone = Zone::findOrFail($id);
        return view('zones.show', compact('zone'));
    }

    public function edit($id)
    {
        $zone = Zone::findOrFail($id);
        return view('zones.edit', compact('zone'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'zones' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'radius' => 'nullable|integer|min:1|max:1000',
        ]);

        $zone = Zone::findOrFail($id);
        $zone->update([
            'zones' => $request->zones,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius ?? 10,
            'user_id' => Auth::user()->id,
        ]);

        return redirect()->route('zones.index')->with('success', 'Zone updated successfully.');
    }

    public function destroy($id)
    {
        $zone = Zone::findOrFail($id);
        $zone->delete();

        return redirect()->route('zones.index')->with('success', 'Zone deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');
        Zone::whereIn('id', $ids)->delete();
        return redirect()->route('zones.index')->with('success', 'Zones deleted successfully.');
    }
}