@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Judge</h3>

<form action="{{ route('judges.update',$judge) }}" method="POST">

@csrf
@method('PUT')

@include('judges._form')

</form>

</div>

@endsection
