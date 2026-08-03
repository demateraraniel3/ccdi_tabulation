@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Judge</h3>

<form action="{{ route('judges.store') }}" method="POST">

@csrf

@include('judges._form')

</form>

</div>

@endsection
