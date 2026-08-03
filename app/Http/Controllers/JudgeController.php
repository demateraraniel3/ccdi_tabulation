<?php

namespace App\Http\Controllers;

use App\Models\Judge;
use App\Models\Contest;
use Illuminate\Http\Request;

class JudgeController extends Controller
{
    public function index()
    {
        $judges = Judge::with('contest')
            ->latest()
            ->paginate(10);

        return view('judges.index', compact('judges'));
    }

    public function create()
    {
        $contests = Contest::orderBy('name')->get();

        return view('judges.create', compact('contests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'name'       => 'required|string|max:255',
        ]);

        do {
            $accessCode = strtoupper(substr(md5(uniqid('', true)), 0, 8));
        } while (Judge::where('access_code', $accessCode)->exists());

        $validated['access_code'] = $accessCode;

        Judge::create($validated);

        return redirect()
            ->route('judges.index')
            ->with('success', 'Judge added successfully.');
    }

    public function show(Judge $judge)
    {
        return view('judges.show', compact('judge'));
    }

    public function edit(Judge $judge)
    {
        $contests = Contest::orderBy('name')->get();

        return view('judges.edit', compact('judge', 'contests'));
    }

    public function update(Request $request, Judge $judge)
    {
        $validated = $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'name'       => 'required|string|max:255',
        ]);

        $judge->update($validated);

        return redirect()
            ->route('judges.index')
            ->with('success', 'Judge updated successfully.');
    }

    public function destroy(Judge $judge)
    {
        $judge->delete();

        return redirect()
            ->route('judges.index')
            ->with('success', 'Judge deleted successfully.');
    }
}
