@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

<h2>Exposure Management</h2>

<a href="{{ route('exposures.create') }}"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Exposure

</a>

</div>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-light">

<tr>

<th>ID</th>

<th>Contest</th>

<th>Exposure</th>

<th>Order</th>

<th>Carry %</th>

<th>Top N</th>

<th>Final</th>

<th>Action</th>

</tr>

</thead>

<tbody>

@forelse($exposures as $exposure)

<tr>

<td>{{ $exposure->id }}</td>

<td>{{ $exposure->contest->name }}</td>

<td>{{ $exposure->name }}</td>

<td>{{ $exposure->order }}</td>

<td>{{ $exposure->carry_percentage }}%</td>

<td>{{ $exposure->top_n ?? '-' }}</td>

<td>

@if($exposure->is_final)

<span class="badge bg-success">

YES

</span>

@else

<span class="badge bg-secondary">

NO

</span>

@endif

</td>

<td>

<a href="{{ route('exposures.edit',$exposure) }}"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<form
action="{{ route('exposures.destroy',$exposure) }}"
method="POST"
class="d-inline">

@csrf

@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Exposure?')">

<i class="bi bi-trash"></i>

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="8"
class="text-center">

No Exposure Found

</td>

</tr>

@endforelse

</tbody>

</table>

{{ $exposures->links() }}

</div>

</div>

@endsection
