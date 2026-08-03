@extends('layouts.app')

@section('content')

<div class="container">

<h3 class="mb-4">

{{ $contest->name }}

</h3>

<h5>

Exposure :

{{ $exposure->name }}

</h5>

<h5>

Judge :

{{ $judge->name }}

</h5>

<form action="{{ route('scores.store') }}" method="POST">

@csrf

<input type="hidden" name="contest_id" value="{{ $contest->id }}">
<input type="hidden" name="exposure_id" value="{{ $exposure->id }}">
<input type="hidden" name="judge_id" value="{{ $judge->id }}">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Contestant</th>

@foreach($criteria as $c)

<th>

{{ $c->name }}

<br>

({{ $c->percentage }}%)

</th>

@endforeach

</tr>

</thead>

<tbody>

@foreach($contestants as $contestant)

<tr>

<td>{{ $contestant->number }}</td>

<td>{{ $contestant->name }}</td>

@foreach($criteria as $c)

<td>

<input
type="number"
step="0.01"
min="{{ $c->min_score }}"
max="{{ $c->max_score }}"
name="scores[{{ $contestant->id }}][{{ $c->id }}]"
class="form-control"
required>

</td>

@endforeach

</tr>

@endforeach

</tbody>

</table>

<button class="btn btn-success">

Save Scores

</button>

<a href="{{ route('scores.index') }}" class="btn btn-secondary">

Back

</a>

</form>

</div>

@endsection
