@csrf

<div class="mb-3">
    <label class="form-label">Contest Name</label>
    <input type="text"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $contest->name ?? '') }}"
           required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Contest Type</label>

    <select name="type"
            class="form-select @error('type') is-invalid @enderror"
            required>

        <option value="">Select Type</option>

        <option value="Single"
            {{ old('type', $contest->type ?? '')=='Single'?'selected':'' }}>
            Single
        </option>

        <option value="Double"
            {{ old('type', $contest->type ?? '')=='Double'?'selected':'' }}>
            Double
        </option>

        <option value="Group"
            {{ old('type', $contest->type ?? '')=='Group'?'selected':'' }}>
            Group
        </option>

    </select>

    @error('type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">Judge Limit</label>

<input type="number"
name="judge_limit"
class="form-control"
value="{{ old('judge_limit',$contest->judge_limit ?? '') }}"
required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">Contestant Limit</label>

<input type="number"
name="contestant_limit"
class="form-control"
value="{{ old('contestant_limit',$contest->contestant_limit ?? '') }}"
required>

</div>

</div>

</div>

<div class="mb-3">

<label class="form-label">Tabulator Name</label>

<input type="text"
name="tabulator_name"
class="form-control"
value="{{ old('tabulator_name',$contest->tabulator_name ?? '') }}"
required>

</div>

<div class="mb-3">

<label class="form-label">Contest Logo</label>

<input type="file"
name="logo"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">Pageant Logo</label>

<input type="file"
name="pageant_logo"
class="form-control">

</div>

<button class="btn btn-primary">

<i class="bi bi-save"></i>

Save Contest

</button>

<a href="{{ route('contests.index') }}"
class="btn btn-secondary">

Cancel

</a>
