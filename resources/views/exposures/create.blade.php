@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Create Exposure</h4>

</div>

<div class="card-body">

<form action="{{ route('exposures.store') }}"
method="POST">

@include('exposures._form')

</form>

</div>

</div>

@endsection
