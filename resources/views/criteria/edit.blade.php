@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-warning">

<h4>Edit Criteria</h4>

</div>

<div class="card-body">

<form action="{{ route('criteria.update',$criteria) }}" method="POST">

@method('PUT')

@include('criteria._form')

</form>

</div>

</div>

@endsection
