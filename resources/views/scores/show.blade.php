@extends('layouts.app')

@section('content')

<div class="container">

<h2>All Scores</h2>

<table class="table table-striped table-bordered">

<thead>

<tr>

<th>Contest</th>
<th>Exposure</th>
<th>Contestant</th>
<th>Judge</th>
<th>Criteria</th>
<th>Score</th>

</tr>

</thead>

<tbody>

@foreach($scores as $score)

<tr>

<td>{{ $score->contest->name }}</td>

<td>{{ $score->exposure->name }}</td>

<td>{{ $score->contestant->name }}</td>

<td>{{ $score->judge->name }}</td>

<td>{{ $score->criteria->name }}</td>

<td>{{ $score->score }}</td>

</tr>

@endforeach

</tbody>

</table>

{{ $scores->links() }}

</div>

@endsection
