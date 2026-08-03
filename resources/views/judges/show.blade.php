@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>Judge Details</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="200">ID</th>
                    <td>{{ $judge->id }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $judge->name }}</td>
                </tr>

                <tr>
                    <th>Contest</th>
                    <td>{{ $judge->contest->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Access Code</th>
                    <td>{{ $judge->access_code }}</td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $judge->created_at }}</td>
                </tr>

            </table>

            <a href="{{ route('judges.index') }}" class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('judges.edit', $judge) }}" class="btn btn-warning">
                Edit
            </a>

        </div>

    </div>

</div>

@endsection
