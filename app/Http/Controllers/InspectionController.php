<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InspectionController extends Controller
{
    public function index()
    {
        $inspections = MuralInspection::orderByDesc('inspection_date')->get();
        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        // An empty model lets the shared form read $inspection->field safely
        return view('inspections.create', ['inspection' => new MuralInspection()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        // Priority is calculated on the server, never typed by the user
        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'], (int) $data['affected_area_percent']
        );

        // CREATOR ASSIGNMENT: user_id comes from the logged-in admin, not the form
        $request->user()->inspections()->create($data);

        return redirect()->route('inspections.index')->with('success', 'Inspection added.');
    }

    public function show(MuralInspection $inspection)
    {
        return view('inspections.show', compact('inspection'));
    }

    public function edit(MuralInspection $inspection)
    {
        return view('inspections.edit', compact('inspection'));
    }

    public function update(Request $request, MuralInspection $inspection)
    {
        $data = $this->validated($request, $inspection);

        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'], (int) $data['affected_area_percent']
        );

        $inspection->update($data);

        return redirect()->route('inspections.index')->with('success', 'Inspection updated.');
    }

    public function destroy(MuralInspection $inspection)
    {
        $inspection->delete();   // only this one record; other inspections of the mural stay

        return redirect()->route('inspections.index')->with('success', 'Inspection deleted.');
    }

    /**
     * Shared validation for store and update.
     * On update, ignore() lets the record keep its own code + date.
     */
    private function validated(Request $request, ?MuralInspection $inspection = null): array
    {
        return $request->validate([
            'mural_code' => [
                'required', 'string', 'max:20',
                Rule::unique('mural_inspections', 'mural_code')
                    ->where('inspection_date', $request->input('inspection_date'))
                    ->ignore($inspection?->id),
            ],
            'mural_name' => ['required', 'string', 'max:255'],
            'site_type' => ['required', Rule::in(MuralInspection::SITE_TYPES)],
            'inspection_date' => ['required', 'date', 'before_or_equal:today'],
            'condition' => ['required', Rule::in(MuralInspection::CONDITIONS)],
            'affected_area_percent' => ['required', 'integer', 'between:0,100'],
            'inspection_notes' => ['required', 'string'],
        ], [
            'mural_code.unique' => 'This mural already has an inspection on that date.',
            'inspection_date.before_or_equal' => 'The inspection date cannot be in the future.',
            'affected_area_percent.between' => 'The affected area must be a whole number from 0 to 100.',
        ]);
    }
}