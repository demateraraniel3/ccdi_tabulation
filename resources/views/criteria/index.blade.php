@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

<h2>Criteria Management</h2>

<a href="{{ route('criteria.create') }}"
class="btn btn-primary">

Add Criteria

</a>

</div>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Exposure</th>
<th>Criteria</th>
<th>%</th>
<th>Min</th>
<th>Max</th>
<th>Order</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($criteria as $item)

<tr>

<td>{{ $item->id }}</td>

<td>{{ $item->exposure->name }}</td>

<td>{{ $item->name }}</td>

<td>{{ $item->percentage }}%</td>

<td>{{ $item->min_score }}</td>

<td>{{ $item->max_score }}</td>

<td>{{ $item->sort_order }}</td>

<td>

<a href="{{ route('criteria.edit',$item) }}"
class="btn btn-warning btn-sm">Edit</a>

<form
action="{{ route('criteria.destroy',$item) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this criteria?')">

Delete

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

{{ $criteria->links() }}

</div>

</div>

@endsection
