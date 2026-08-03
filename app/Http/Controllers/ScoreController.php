<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Contestant;
use App\Models\Criteria;
use App\Models\Exposure;
use App\Models\Judge;
use App\Models\Score;
use Illuminate\Http\Request;

class ScoreController extends Controller
{

    public function index(Request $request)
    {
        $contestId = $request->contest_id ?? Contest::where('is_active', true)->value('id');

        if (!$contestId) {
            return redirect()
                ->route('contests.index')
                ->with('error', 'No active contest found.');
        }

        $contest = Contest::findOrFail($contestId);

        $exposures = Exposure::where('contest_id', $contestId)
            ->orderBy('order')
            ->get();

        $judges = Judge::where('contest_id', $contestId)->get();

        $contestants = Contestant::where('contest_id', $contestId)
            ->orderBy('number')
            ->get();

        return view('scores.index', compact(
            'contest',
            'exposures',
            'judges',
            'contestants'
        ));
    }

    public function create(Request $request)
    {
        $contest = Contest::findOrFail($request->contest_id);

        $exposure = Exposure::findOrFail($request->exposure_id);

        $judge = Judge::findOrFail($request->judge_id);

        $contestants = Contestant::where('contest_id', $contest->id)
            ->orderBy('number')
            ->get();

        $criteria = Criteria::where('exposure_id', $exposure->id)
            ->orderBy('sort_order')
            ->get();

        return view('scores.create', compact(
            'contest',
            'exposure',
            'judge',
            'contestants',
            'criteria'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'exposure_id' => 'required|exists:exposures,id',
            'judge_id' => 'required|exists:judges,id',
            'scores' => 'required|array',
        ]);

        foreach ($request->scores as $contestantId => $criteriaScores) {

            foreach ($criteriaScores as $criteriaId => $scoreValue) {

                Score::updateOrCreate(

                    [
                        'contest_id' => $request->contest_id,
                        'exposure_id' => $request->exposure_id,
                        'contestant_id' => $contestantId,
                        'judge_id' => $request->judge_id,
                        'criteria_id' => $criteriaId,
                    ],

                    [
                        'score' => $scoreValue
                    ]

                );
            }
        }

        return redirect()
            ->route('scores.index')
            ->with('success', 'Scores saved successfully.');
    }


    public function show()
    {
        $scores = Score::with([
            'contest',
            'contestant',
            'judge',
            'criteria',
            'exposure'
        ])->paginate(20);

        return view('scores.show', compact('scores'));
    }


    public function destroy(Score $score)
    {
        $score->delete();

        return back()->with('success', 'Score deleted successfully.');
    }
}
