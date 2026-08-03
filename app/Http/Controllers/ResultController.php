<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Contestant;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function index(Contest $contest)
    {
        $results = Contestant::leftJoin('scores', 'contestants.id', '=', 'scores.contestant_id')
            ->where('contestants.contest_id', $contest->id)
            ->select(
                'contestants.id',
                'contestants.number',
                'contestants.name',
                DB::raw('COALESCE(SUM(scores.score), 0) as total_score')
            )
            ->groupBy(
                'contestants.id',
                'contestants.number',
                'contestants.name'
            )
            ->orderByDesc('total_score')
            ->get();

        $rank = 1;

        foreach ($results as $result) {
            $result->rank = $rank++;
        }

        return view('results.index', compact('contest', 'results'));
    }

    public function print(Contest $contest)
    {
        $results = Contestant::leftJoin('scores', 'contestants.id', '=', 'scores.contestant_id')
            ->where('contestants.contest_id', $contest->id)
            ->select(
                'contestants.id',
                'contestants.number',
                'contestants.name',
                DB::raw('COALESCE(SUM(scores.score), 0) as total_score')
            )
            ->groupBy(
                'contestants.id',
                'contestants.number',
                'contestants.name'
            )
            ->orderByDesc('total_score')
            ->get();

        $rank = 1;

        foreach ($results as $result) {
            $result->rank = $rank++;
        }

        return view('results.print', compact('contest', 'results'));
    }
}
