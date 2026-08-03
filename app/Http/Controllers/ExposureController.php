<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Exposure;
use Illuminate\Http\Request;

class ExposureController extends Controller
{
    public function index()
    {
        $exposures = Exposure::with('contest')
            ->orderBy('order')
            ->paginate(10);

        return view('exposures.index', compact('exposures'));
    }

    public function create()
    {
        $contests = Contest::orderBy('name')->get();

        return view('exposures.create', compact('contests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'name' => 'required|string|max:255',
            'order' => 'required|integer|min:1',
            'carry_percentage' => 'required|numeric|min:0|max:100',
            'top_n' => 'nullable|integer|min:1',
        ]);

        $validated['is_final'] = $request->boolean('is_final');
        $validated['is_locked'] = false;

        Exposure::create($validated);

        return redirect()
            ->route('exposures.index')
            ->with('success', 'Exposure created successfully.');
    }

    public function show(Exposure $exposure)
    {
        return view('exposures.show', compact('exposure'));
    }

    public function edit(Exposure $exposure)
    {
        $contests = Contest::orderBy('name')->get();

        return view('exposures.edit', compact('exposure', 'contests'));
    }

    public function update(Request $request, Exposure $exposure)
    {
        $validated = $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'name' => 'required|string|max:255',
            'order' => 'required|integer|min:1',
            'carry_percentage' => 'required|numeric|min:0|max:100',
            'top_n' => 'nullable|integer|min:1',
        ]);

        $validated['is_final'] = $request->boolean('is_final');

        $exposure->update($validated);

        return redirect()
            ->route('exposures.index')
            ->with('success', 'Exposure updated successfully.');
    }

    public function destroy(Exposure $exposure)
    {
        $exposure->delete();

        return redirect()
            ->route('exposures.index')
            ->with('success', 'Exposure deleted successfully.');
    }
}
