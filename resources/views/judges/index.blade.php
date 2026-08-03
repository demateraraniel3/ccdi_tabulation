@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>Judges</h3>

        <a href="{{ route('judges.create') }}" class="btn btn-primary">
            Add Judge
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
            <th>ID</th>
            <th>Name</th>
            <th>Contest</th>
            <th>Access Code</th>
            <th width="180">Action</th>
        </tr>

        </thead>

        <tbody>

        @forelse($judges as $judge)

        <tr>

            <td>{{ $judge->id }}</td>

            <td>{{ $judge->name }}</td>

            <td>{{ $judge->contest->name ?? '-' }}</td>

            <td>{{ $judge->access_code }}</td>

            <td>

                <a href="{{ route('judges.edit',$judge) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('judges.destroy',$judge) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="5">

                No Judges Found

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

    {{ $judges->links() }}

</div>

@endsection
