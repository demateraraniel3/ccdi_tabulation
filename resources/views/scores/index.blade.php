@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Tabulation</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>{{ $contest->name }}</h4>
        </div>

        <div class="card-body">

            @if($exposures->count() == 0)

                <div class="alert alert-warning">
                    No exposure available.
                </div>

            @else

                <table class="table table-bordered">

                    <thead>

                    <tr>

                        <th>Exposure</th>
                        <th>Judge</th>
                        <th>Contestants</th>
                        <th width="180">Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($exposures as $exposure)

                        @foreach($judges as $judge)

                        <tr>

                            <td>{{ $exposure->name }}</td>

                            <td>{{ $judge->name }}</td>

                            <td>{{ $contestants->count() }}</td>

                            <td>

                                <a href="{{ route('scores.create',[
                                    'contest_id'=>$contest->id,
                                    'exposure_id'=>$exposure->id,
                                    'judge_id'=>$judge->id
                                ]) }}"

                                class="btn btn-primary btn-sm">

                                    Encode Score

                                </a>

                            </td>

                        </tr>

                        @endforeach

                    @endforeach

                    </tbody>

                </table>

            @endif

        </div>

    </div>

</div>

@endsection
