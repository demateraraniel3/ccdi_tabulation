<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Contestant;
use App\Models\Judge;

class DashboardController extends Controller
{
    public function index()
    {
        $contestCount = Contest::count();
        $contestantCount = Contestant::count();
        $judgeCount = Judge::count();
        $activeContest = Contest::where('is_active', true)->first();

        return view('dashboard.index', compact(
            'contestCount',
            'contestantCount',
            'judgeCount',
            'activeContest'
        ));
    }
}
