<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Relation;

class RelationController extends Controller
{
    public function create()
    {
        return view('relations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Relation::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('relations.create')->with('success', 'Relation created successfully!');
    }
    public function index(Request $request)
    {
        $search = $request->input('search');
        $relations = Relation::query()
            ->when($search, fn($query) => $query->where('name', 'like', "%$search%"))
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('relations.index', compact('relations'));
    }
    public function edit($id)
    {
        $relation = Relation::findOrFail($id);
        return view('relations.edit', compact('relation'));
    }
    public function update(Request $request, $id)
    {
        $relation = Relation::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:relations,name,' . $relation->id,
            'description' => 'nullable|string|max:1000',
        ]);

        $relation->update($request->only('name', 'description'));

        return redirect()->route('relations.index')->with('success', 'Relation updated successfully.');
    }
    public function show($id)
    {
        $relation = Relation::findOrFail($id);
        return view('relations.show', compact('relation'));
    }
    public function destroy($id)
    {
        $relation = Relation::findOrFail($id);
        $relation->delete();

        return redirect()->route('relations.index')->with('success', 'Relation deleted successfully.');
    }

}
