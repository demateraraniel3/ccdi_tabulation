@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Contestant</h3>

<form action="{{ route('contestants.update',$contestant) }}" method="POST">

    @csrf
    @method('PUT')

    @include('contestants.form')

</form>

</div>

@endsection
