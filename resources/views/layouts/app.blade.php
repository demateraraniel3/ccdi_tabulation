<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCDI Electronic Tabulation System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            margin:0;
            background:#f5f6fa;
        }

        .sidebar{
            position:fixed;
            top:0;
            left:0;
            width:250px;
            height:100vh;
            background:#0d6efd;
            overflow-y:auto;
        }

        .sidebar h4{
            color:#fff;
            text-align:center;
            padding:20px 10px;
            border-bottom:1px solid rgba(255,255,255,.2);
        }

        .sidebar a{
            display:block;
            color:#fff;
            padding:14px 20px;
            text-decoration:none;
            transition:.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,.15);
        }

        .content{
            margin-left:250px;
            padding:20px;
        }

        .navbar{
            margin-left:250px;
        }

        .card{
            border:none;
            border-radius:12px;
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h4>CCDI Admin</h4>

    <a href="{{ route('dashboard') }}">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="{{ route('contests.index') }}">
        <i class="bi bi-trophy"></i>
        Contests
    </a>

    <a href="{{ route('exposures.index') }}">
        <i class="bi bi-grid"></i>
        Exposures
    </a>

    <a href="{{ route('criteria.index') }}">
        <i class="bi bi-list-check"></i>
        Criteria
    </a>

    <a href="{{ route('contestants.index') }}">
        <i class="bi bi-people"></i>
        Contestants
    </a>

    <a href="{{ route('judges.index') }}">
        <i class="bi bi-person-badge"></i>
        Judges
    </a>

    <a href="{{ route('tabulation.index') }}">
        <i class="bi bi-pencil-square"></i>
        Tabulation
    </a>

    <a href="{{ route('results.index',['contest'=>1]) }}">
        <i class="bi bi-bar-chart"></i>
        Results
    </a>

    <a href="{{ route('results.print',['contest'=>1]) }}">
        <i class="bi bi-printer"></i>
        Reports
    </a>

</div>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container-fluid">

        <span class="navbar-brand">
            CCDI Electronic Tabulation System
        </span>

    </div>
</nav>

<div class="content">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
