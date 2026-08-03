@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>

Welcome,

{{ $judge->name }}

</h3>

</div>

<div class="card-body">

@if($currentExposure)

<div class="alert alert-info">

<h4>

Current Exposure

</h4>

<h3>

{{ $currentExposure->name }}

</h3>

</div>

<a
href="{{ route('judge.score') }}"
class="btn btn-primary">

Start Scoring

</a>

@else

<div class="alert alert-warning">

No Active Exposure

</div>

@endif

<form
action="{{ route('judge.logout') }}"
method="POST"
class="mt-4">

@csrf

<button class="btn btn-danger">

Logout

</button>

</form>

</div>

</div>

@endsection
