<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\Exposure;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    public function index()
    {
        $criteria = Criteria::with('exposure.contest')
            ->orderBy('sort_order')
            ->paginate(10);

        return view('criteria.index', compact('criteria'));
    }

    public function create()
    {
        $exposures = Exposure::with('contest')->get();

        return view('criteria.create', compact('exposures'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exposure_id' => 'required|exists:exposures,id',
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'min_score' => 'required|numeric',
            'max_score' => 'required|numeric|gte:min_score',
            'sort_order' => 'required|integer|min:1',
        ]);

        $total = Criteria::where('exposure_id', $request->exposure_id)
            ->sum('percentage');

        if (($total + $request->percentage) > 100) {
            return back()
                ->withInput()
                ->withErrors([
                    'percentage' => 'Total percentage cannot exceed 100%.'
                ]);
        }

        Criteria::create($request->all());

        return redirect()
            ->route('criteria.index')
            ->with('success', 'Criteria created successfully.');
    }

    public function show(Criteria $criteria)
    {
        return view('criteria.show', compact('criteria'));
    }

    public function edit(Criteria $criteria)
    {
        $exposures = Exposure::with('contest')->get();

        return view('criteria.edit', compact('criteria', 'exposures'));
    }

    public function update(Request $request, Criteria $criteria)
    {
        $request->validate([
            'exposure_id' => 'required|exists:exposures,id',
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'min_score' => 'required|numeric',
            'max_score' => 'required|numeric|gte:min_score',
            'sort_order' => 'required|integer|min:1',
        ]);

        $total = Criteria::where('exposure_id', $request->exposure_id)
            ->where('id', '!=', $criteria->id)
            ->sum('percentage');

        if (($total + $request->percentage) > 100) {
            return back()
                ->withInput()
                ->withErrors([
                    'percentage' => 'Total percentage cannot exceed 100%.'
                ]);
        }

        $criteria->update($request->all());

        return redirect()
            ->route('criteria.index')
            ->with('success', 'Criteria updated successfully.');
    }

    public function destroy(Criteria $criteria)
    {
        $criteria->delete();

        return redirect()
            ->route('criteria.index')
            ->with('success', 'Criteria deleted successfully.');
    }
}
