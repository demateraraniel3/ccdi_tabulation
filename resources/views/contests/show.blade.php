@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-info text-white">

<h4>Contest Details</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="250">Contest Name</th>

<td>{{ $contest->name }}</td>

</tr>

<tr>

<th>Contest Type</th>

<td>{{ $contest->type }}</td>

</tr>

<tr>

<th>Judge Limit</th>

<td>{{ $contest->judge_limit }}</td>

</tr>

<tr>

<th>Contestant Limit</th>

<td>{{ $contest->contestant_limit }}</td>

</tr>

<tr>

<th>Tabulator</th>

<td>{{ $contest->tabulator_name }}</td>

</tr>

<tr>

<th>Status</th>

<td>

@if($contest->is_active)

<span class="badge bg-success">

Active

</span>

@else

<span class="badge bg-secondary">

Inactive

</span>

@endif

</td>

</tr>

</table>

<a href="{{ route('contests.edit',$contest) }}"
class="btn btn-warning">

Edit

</a>

<a href="{{ route('contests.index') }}"
class="btn btn-secondary">

Back

</a>

</div>

</div>

@endsection
