@extends('layouts.app')

@section('content')

@if ($errors->any())
    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>
@endif

<div class="container">

<h3>Add Contestant</h3>

<form action="{{ route('contestants.store') }}" method="POST">

    @csrf

    @include('contestants.form')

</form>

</div>

@endsection
