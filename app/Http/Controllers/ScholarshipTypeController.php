<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipType;
use Illuminate\Http\Request;

class ScholarshipTypeController extends Controller
{
    public function index()
    {
        $types = ScholarshipType::orderBy('name')->get();
        $activeCount = $types->where('active', true)->count();
        $inactiveCount = $types->where('active', false)->count();
        return view('scholarship_types.index', compact('types','activeCount','inactiveCount'));
    }

    public function create()
    {
        return view('scholarship_types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:scholarship_types,name',
            'description' => 'nullable|string|max:1000',
            'active' => 'nullable|boolean'
        ]);
        $data['active'] = $request->has('active') ? (bool)$request->active : true;
        ScholarshipType::create($data);
        return redirect()->route('scholarship-types.index')->with('success','Scholarship type created.');
    }

    public function edit(ScholarshipType $scholarshipType)
    {
        return view('scholarship_types.edit', compact('scholarshipType'));
    }

    public function update(Request $request, ScholarshipType $scholarshipType)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:scholarship_types,name,' . $scholarshipType->id,
            'description' => 'nullable|string|max:1000',
            'active' => 'nullable|boolean'
        ]);
        $data['active'] = $request->has('active') ? (bool)$request->active : $scholarshipType->active;
        $scholarshipType->update($data);
        return redirect()->route('scholarship-types.index')->with('success','Scholarship type updated.');
    }

    public function destroy(ScholarshipType $scholarshipType)
    {
        // Prevent deletion if in use by scholars
        if ($scholarshipType->scholars()->count() > 0) {
            return back()->withErrors(['delete' => 'Cannot delete: this type is assigned to one or more scholars. Mark it inactive instead.']);
        }
        $scholarshipType->delete();
        return redirect()->route('scholarship-types.index')->with('success','Scholarship type deleted.');
    }

    public function toggleActive(ScholarshipType $scholarshipType)
    {
        $scholarshipType->active = ! $scholarshipType->active;
        $scholarshipType->save();
        return redirect()->route('scholarship-types.index')->with('success', 'Scholarship type '.($scholarshipType->active ? 'activated' : 'deactivated').'.');
    }
}
