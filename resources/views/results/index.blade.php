@extends('layouts.app')

@section('content')

<div class="container">

<h3 class="mb-4">

{{ $contest->name }} Results

</h3>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>Rank</th>

<th>No.</th>

<th>Contestant</th>

<th>Total Score</th>

</tr>

</thead>

<tbody>

@foreach($results as $result)

<tr>

<td>{{ $result->rank }}</td>

<td>{{ $result->number }}</td>

<td>{{ $result->name }}</td>

<td>{{ number_format($result->total_score,2) }}</td>

</tr>

@endforeach

</tbody>

</table>

<a href="{{ route('results.print',$contest) }}"
class="btn btn-success">

Print Results

</a>

</div>

@endsection
