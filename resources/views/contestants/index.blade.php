@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>Contestants</h3>

        <a href="{{ route('contestants.create') }}" class="btn btn-primary">
            Add Contestant
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">

        <thead>

        <tr>
            <th>No.</th>
            <th>Contest</th>
            <th>Number</th>
            <th>Name</th>
            <th>Gender</th>
            <th width="180">Action</th>
        </tr>

        </thead>

        <tbody>

        @forelse($contestants as $contestant)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $contestant->contest->name }}</td>

            <td>{{ $contestant->number }}</td>

            <td>{{ $contestant->name }}</td>

            <td>{{ $contestant->gender }}</td>

            <td>

                <a href="{{ route('contestants.edit',$contestant) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('contestants.destroy',$contestant) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete?')">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="6" class="text-center">
                No contestants found.
            </td>
        </tr>

        @endforelse

        </tbody>

    </table>

    {{ $contestants->links() }}

</div>

@endsection
