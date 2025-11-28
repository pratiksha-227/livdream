<?php

namespace App\Http\Controllers;

use App\Models\ApplicationArea;
use Illuminate\Http\Request;

class ApplicationAreaController extends Controller
{
    public function index()
    {
        $areas = ApplicationArea::all();
        return view('application_area.index', compact('areas'));
    }

    public function create()
    {
        return view('application_area.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        ApplicationArea::create($request->all());
        return redirect()->route('application_areas.index')->with('success', 'Application Area created successfully.');
    }

    public function edit(ApplicationArea $application_area)
    {
        return view('application_area.edit', compact('application_area'));
    }

    public function update(Request $request, ApplicationArea $application_area)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $application_area->update($request->all());
        return redirect()->route('application_areas.index')->with('success', 'Application Area updated successfully.');
    }

    public function destroy(ApplicationArea $application_area)
    {
        $application_area->delete();
        return redirect()->route('application_areas.index')->with('success', 'Application Area deleted successfully.');
    }

    /**
     * Remove multiple application areas from storage.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:application_areas,id'
        ]);

        $deletedCount = \App\Models\ApplicationArea::whereIn('id', $request->ids)->delete();

        return redirect()->route('application_areas.index')
            ->with('success', $deletedCount . ' application area(s) deleted successfully.');
    }

    public function show($id)
    {
        $application_area = \App\Models\ApplicationArea::findOrFail($id);
        return view('application_area.show', compact('application_area'));
    }
}