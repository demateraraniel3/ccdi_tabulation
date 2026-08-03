@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-warning">

<h4>Edit Exposure</h4>

</div>

<div class="card-body">

<form action="{{ route('exposures.update',$exposure) }}"
method="POST">

@method('PUT')

@include('exposures._form')

</form>

</div>

</div>

@endsection
