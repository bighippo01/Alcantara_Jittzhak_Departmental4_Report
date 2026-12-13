<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\Request;

class MuralInspectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inspections = MuralInspection::latest('inspection_date')->get();

        return view('inspections.index', compact('inspections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inspections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'mural_code' => 'required|string|max:255',
            'mural_name' => 'required|string|max:255',
            'site_type' => 'required|string|max:255',
            'inspection_date' => 'required|date',
            'condition' => 'required|string|max:255',
            'affected_area_percent' => 'required|integer|min:0|max:100',
            'inspection_notes' => 'required'
        ]);
        if ($data['condition'] == 'Damaged' ||
            $data['affected_area_percent'] >= 50) {
            $data['follow_up_priority'] = 'Urgent';
        } elseif ($data['condition'] == 'Peeling' ||
                  $data['affected_area_percent'] >= 20) {
            $data['follow_up_priority'] = 'Scheduled';
        } else {
            $data['follow_up_priority'] = 'Routine';
        }
         $data['user_id'] = auth()->id();

        MuralInspection::create($data);

        return redirect()->route('inspections.index')
            ->with('success', 'Inspection added!');
    }


    /**
     * Display the specified resource.
     */
    public function show(MuralInspection $inspection)
    {
        return view('inspections.show', compact('inspection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MuralInspection $inspection)
    {
        return view('inspections.edit', compact('inspection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MuralInspection $inspection)
    {
          $data = $request->validate([
            'mural_code' => 'required',
            'mural_name' => 'required',
            'site_type' => 'required|in:Park,School,Public Market,Community Center',
            'inspection_date' => 'required|date|before_or_equal:today',
            'condition' => 'required|in:Good,Faded,Peeling,Damaged',
            'affected_area_percent' => 'required|integer|min:0|max:100',
            'inspection_notes' => 'required'
        ]);

         if ($data['condition'] == 'Damaged' ||
            $data['affected_area_percent'] >= 50) {
            $data['follow_up_priority'] = 'Urgent';
        } elseif ($data['condition'] == 'Peeling' ||
                  $data['affected_area_percent'] >= 20) {
            $data['follow_up_priority'] = 'Scheduled';
        } else {
            $data['follow_up_priority'] = 'Routine';
        }

        $inspection->update($data);

        return redirect()->route('inspections.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MuralInspection $inspection)
    {
        $inspection->delete();

        return redirect()->route('inspections.index')
            ->with('success', 'Inspection deleted!');
    }
}
