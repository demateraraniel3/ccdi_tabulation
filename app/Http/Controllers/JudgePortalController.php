<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Judge;
use App\Models\Exposure;
use App\Models\Contestant;
use App\Models\Criteria;
use App\Models\Score;

class JudgePortalController extends Controller
{
    public function login()
    {
        return view('judge.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'access_code' => 'required|string',
        ]);

        $judge = Judge::where('access_code', $request->access_code)->first();

        if (!$judge) {
            return back()->withErrors([
                'access_code' => 'Invalid Access Code.'
            ]);
        }

        session([
            'judge_id' => $judge->id,
            'judge_name' => $judge->name,
            'contest_id' => $judge->contest_id,
        ]);

        return redirect()->route('judge.dashboard');
    }

    public function dashboard()
    {
        if (!session()->has('judge_id')) {
            return redirect()->route('judge.login');
        }

        $judge = Judge::findOrFail(session('judge_id'));

        $currentExposure = Exposure::where('contest_id', session('contest_id'))
            ->where('is_locked', false)
            ->orderBy('order')
            ->first();

        return view('judge.dashboard', compact('judge', 'currentExposure'));
    }

    public function score()
    {
        if (!session()->has('judge_id')) {
            return redirect()->route('judge.login');
        }

        $judge = Judge::findOrFail(session('judge_id'));

        $exposure = Exposure::where('contest_id', session('contest_id'))
            ->where('is_locked', false)
            ->orderBy('order')
            ->first();

        if (!$exposure) {
            return redirect()->route('judge.dashboard')
                ->with('error', 'No active exposure.');
        }

        $contestants = Contestant::where('contest_id', session('contest_id'))
            ->orderBy('number')
            ->get();

        $criteria = Criteria::where('exposure_id', $exposure->id)
            ->orderBy('sort_order')
            ->get();

        return view('judge.score', compact(
            'judge',
            'contestants',
            'criteria',
            'exposure'
        ));
    }

    public function submitScore(Request $request)
    {
        if (!$request->has('scores')) {
            return back()->with('error', 'No scores submitted.');
        }

        foreach ($request->scores as $contestantId => $criteriaScores) {
            foreach ($criteriaScores as $criteriaId => $value) {

                Score::updateOrCreate(
                    [
                        'contest_id'    => session('contest_id'),
                        'exposure_id'   => $request->exposure_id,
                        'contestant_id' => $contestantId,
                        'judge_id'      => session('judge_id'),
                        'criteria_id'   => $criteriaId,
                    ],
                    [
                        'score' => $value,
                    ]
                );
            }
        }

        return redirect()
            ->route('judge.dashboard')
            ->with('success', 'Scores submitted successfully.');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('judge.login');
    }
}
