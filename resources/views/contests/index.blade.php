@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Contest Management</h2>

    <a href="{{ route('contests.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add Contest
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}

    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
        <strong>Contest List</strong>
    </div>

    <div class="card-body">

        @if($contests->count())

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="70">ID</th>

                        <th>Contest Name</th>

                        <th>Type</th>

                        <th>Judges</th>

                        <th>Contestants</th>

                        <th>Tabulator</th>

                        <th>Status</th>

                        <th width="220">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($contests as $contest)

                    <tr>

                        <td>{{ $contest->id }}</td>

                        <td>{{ $contest->name }}</td>

                        <td>{{ ucfirst($contest->type) }}</td>

                        <td>{{ $contest->judge_limit }}</td>

                        <td>{{ $contest->contestant_limit }}</td>

                        <td>{{ $contest->tabulator_name }}</td>

                        <td>

                            @if($contest->is_active)

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('contests.show',$contest) }}"
                               class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('contests.edit',$contest) }}"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('contests.destroy',$contest) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this contest?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $contests->links() }}

        </div>

        @else

        <div class="text-center py-5">

            <i class="bi bi-trophy display-3 text-secondary"></i>

            <h4 class="mt-3">
                No contests found.
            </h4>

            <a href="{{ route('contests.create') }}"
               class="btn btn-primary mt-3">

                Create First Contest

            </a>

        </div>

        @endif

    </div>

</div>

@endsection
