<!DOCTYPE html>
<html>
<head>

<title>Judge Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Judge Login</h4>

</div>

<div class="card-body">

@if($errors->any())

<div class="alert alert-danger">

{{ $errors->first() }}

</div>

@endif

<form action="{{ route('judge.authenticate') }}" method="POST">

@csrf

<div class="mb-3">

<label>Access Code</label>

<input
type="text"
name="access_code"
class="form-control"
required>

</div>

<button class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
