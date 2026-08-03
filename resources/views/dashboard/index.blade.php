@extends('layouts.app')

@section('content')

<h2 class="mb-4">

Dashboard

</h2>

<div class="row">

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h6>Total Contests</h6>

<h2>{{ $contestCount }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h6>Contestants</h6>

<h2>{{ $contestantCount }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h6>Judges</h6>

<h2>{{ $judgeCount }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow">

<div class="card-body">

<h6>Active Contest</h6>

<h5>

{{ $activeContest?->name ?? 'None' }}

</h5>
<div class="card shadow">
    <div class="card-body">
        <h5>Results</h5>
        <a href="{{ route('contests.index') }}" class="btn btn-success">
            View Results
        </a>
    </div>
</div>

</div>

</div>

</div>

</div>

@endsection
