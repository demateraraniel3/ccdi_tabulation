@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Create Criteria</h4>

</div>

<div class="card-body">

<form action="{{ route('criteria.store') }}" method="POST">

@include('criteria._form')

</form>

</div>

</div>

@endsection
