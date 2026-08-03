@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-warning">

<h4>Edit Contest</h4>

</div>

<div class="card-body">

<form action="{{ route('contests.update',$contest) }}"
method="POST"
enctype="multipart/form-data">

@method('PUT')

@include('contests._form')

</form>

</div>

</div>

@endsection
