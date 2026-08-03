<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\ExposureController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\ContestantController;
use App\Http\Controllers\JudgeController;
use App\Http\Controllers\JudgePortalController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ScoreController;

Route::resource('scores', ScoreController::class);

Route::get('/tabulation', [ScoreController::class, 'index'])
    ->name('tabulation.index');

Route::get('/reports', [ResultController::class, 'print'])
    ->name('reports.index');

Route::get(
    '/contests/{contest}/results',
    [ResultController::class,'index']
)->name('results.index');

Route::get(
    '/contests/{contest}/results/print',
    [ResultController::class,'print']
)->name('results.print');

Route::middleware([])->group(function () {

    Route::get('/judge/score', [JudgePortalController::class, 'score'])
        ->name('judge.score');

    Route::post('/judge/submit-score', [JudgePortalController::class, 'submitScore'])
        ->name('judge.submitScore');

});

Route::get('/judge/score', [JudgePortalController::class, 'score'])
    ->name('judge.score');

Route::post('/judge/submit-score', [JudgePortalController::class, 'submitScore'])
    ->name('judge.submitScore');

Route::get('/judge', [JudgePortalController::class, 'login'])->name('judge.login');

Route::post('/judge/login', [JudgePortalController::class, 'authenticate'])->name('judge.authenticate');

Route::get('/judge/dashboard', [JudgePortalController::class, 'dashboard'])->name('judge.dashboard');

Route::post('/judge/logout', [JudgePortalController::class, 'logout'])->name('judge.logout');

Route::resource('judges', JudgeController::class);

Route::resource('contestants', ContestantController::class);

Route::resource('criteria', CriteriaController::class);

Route::resource('exposures', ExposureController::class);

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('contests', ContestController::class);
