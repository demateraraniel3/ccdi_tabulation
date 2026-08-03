<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Contestant;
use Illuminate\Http\Request;

class ContestantController extends Controller
{
    public function index()
    {
        $contestants = Contestant::with('contest')
            ->orderBy('number')
            ->paginate(10);

        return view('contestants.index', compact('contestants'));
    }

    public function create()
    {
        $contests = Contest::orderBy('name')->get();

        return view('contestants.create', compact('contests'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'contest_id'   => 'required|exists:contests,id',
        'number'       => 'required|integer|min:1',
        'name'         => 'required|string|max:255',
        'second_name'  => 'nullable|string|max:255',
        'team_name'    => 'nullable|string|max:255',
        'gender'       => 'required|in:Male,Female,Group',
    ]);

    $exists = Contestant::where('contest_id', $validated['contest_id'])
        ->where('number', $validated['number'])
        ->exists();

    if ($exists) {
        return redirect()
            ->back()
            ->withInput()
            ->withErrors([
                'number' => 'Contestant number already exists for this contest.'
            ]);
    }

    try {

        Contestant::create($validated);

        return redirect()
            ->route('contestants.index')
            ->with('success', 'Contestant created successfully.');

    } catch (\Exception $e) {

        return redirect()
            ->back()
            ->withInput()
            ->withErrors([
                'database' => $e->getMessage()
            ]);

    }
}

    public function show(Contestant $contestant)
    {
        return view('contestants.show', compact('contestant'));
    }

    public function edit(Contestant $contestant)
    {
        $contests = Contest::orderBy('name')->get();

        return view('contestants.edit', compact('contestant', 'contests'));
    }

    public function update(Request $request, Contestant $contestant)
    {
        $validated = $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'number' => 'required|integer|min:1',
            'name' => 'required|string|max:255',
            'second_name' => 'nullable|string|max:255',
            'team_name' => 'nullable|string|max:255',
            'gender' => 'required|in:Male,Female,Group',
        ]);

        $exists = Contestant::where('contest_id', $validated['contest_id'])
            ->where('number', $validated['number'])
            ->where('id', '!=', $contestant->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'number' => 'Contestant number already exists.'
                ]);
        }

        $contestant->update($validated);

        return redirect()
            ->route('contestants.index')
            ->with('success', 'Contestant updated successfully.');
    }

    public function destroy(Contestant $contestant)
    {
        $contestant->delete();

        return redirect()
            ->route('contestants.index')
            ->with('success', 'Contestant deleted successfully.');
    }
}
