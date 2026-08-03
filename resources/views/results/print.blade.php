<!DOCTYPE html>
<html>

<head>

<title>Results</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body onload="window.print()">

<div class="container mt-5">

<h2 class="text-center">

{{ $contest->name }}

</h2>

<h4 class="text-center">

FINAL RESULTS

</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>Rank</th>

<th>No.</th>

<th>Name</th>

<th>Total</th>

</tr>

</thead>

<tbody>

@php

$rank=1;

@endphp

@foreach($results as $result)

<tr>

<td>{{ $rank++ }}</td>

<td>{{ $result->number }}</td>

<td>{{ $result->name }}</td>

<td>{{ number_format($result->total_score,2) }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</body>

</html>
