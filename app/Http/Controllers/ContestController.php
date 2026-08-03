<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use Illuminate\Http\Request;

class ContestController extends Controller
{

    public function index()
    {
        $contests = Contest::latest()->paginate(10);

        return view('contests.index', compact('contests'));
    }


    public function create()
    {
        return view('contests.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|max:255',
            'type'              => 'required',
            'judge_limit'       => 'required|integer|min:1',
            'contestant_limit'  => 'required|integer|min:1',
            'tabulator_name'    => 'required|max:255',
            'logo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pageant_logo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $logo = null;
        $pageantLogo = null;

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('pageant_logo')) {
            $pageantLogo = $request->file('pageant_logo')->store('logos', 'public');
        }

        Contest::create([
            'name'              => $request->name,
            'type'              => $request->type,
            'judge_limit'       => $request->judge_limit,
            'contestant_limit'  => $request->contestant_limit,
            'tabulator_name'    => $request->tabulator_name,
            'logo'              => $logo,
            'pageant_logo'      => $pageantLogo,
            'is_active'         => false,
            'is_completed'      => false,
        ]);

        return redirect()
            ->route('contests.index')
            ->with('success', 'Contest created successfully.');
    }


    public function show(Contest $contest)
    {
        return view('contests.show', compact('contest'));
    }


    public function edit(Contest $contest)
    {
        return view('contests.edit', compact('contest'));
    }


    public function update(Request $request, Contest $contest)
    {
        $request->validate([
            'name'              => 'required|max:255',
            'type'              => 'required',
            'judge_limit'       => 'required|integer|min:1',
            'contestant_limit'  => 'required|integer|min:1',
            'tabulator_name'    => 'required|max:255',
            'logo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pageant_logo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'              => $request->name,
            'type'              => $request->type,
            'judge_limit'       => $request->judge_limit,
            'contestant_limit'  => $request->contestant_limit,
            'tabulator_name'    => $request->tabulator_name,
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('pageant_logo')) {
            $data['pageant_logo'] = $request->file('pageant_logo')->store('logos', 'public');
        }

        $contest->update($data);

        return redirect()
            ->route('contests.index')
            ->with('success', 'Contest updated successfully.');
    }


    public function destroy(Contest $contest)
    {
        $contest->delete();

        return redirect()
            ->route('contests.index')
            ->with('success', 'Contest deleted successfully.');
    }
}
