@csrf

<div class="mb-3">
    <label class="form-label">Exposure</label>

    <select name="exposure_id" class="form-select" required>

        <option value="">Select Exposure</option>

        @foreach($exposures as $exposure)

        <option value="{{ $exposure->id }}"
        {{ old('exposure_id',$criteria->exposure_id ?? '')==$exposure->id?'selected':'' }}>

        {{ $exposure->contest->name }} -
        {{ $exposure->name }}

        </option>

        @endforeach

    </select>

</div>

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name',$criteria->name ?? '') }}"
required>

</div>

<div class="row">

<div class="col-md-3">

<label>Percentage</label>

<input
type="number"
step="0.01"
name="percentage"
class="form-control"
value="{{ old('percentage',$criteria->percentage ?? '') }}"
required>

</div>

<div class="col-md-3">

<label>Minimum Score</label>

<input
type="number"
step="0.01"
name="min_score"
class="form-control"
value="{{ old('min_score',$criteria->min_score ?? '') }}"
required>

</div>

<div class="col-md-3">

<label>Maximum Score</label>

<input
type="number"
step="0.01"
name="max_score"
class="form-control"
value="{{ old('max_score',$criteria->max_score ?? '') }}"
required>

</div>

<div class="col-md-3">

<label>Sort Order</label>

<input
type="number"
name="sort_order"
class="form-control"
value="{{ old('sort_order',$criteria->sort_order ?? 1) }}"
required>

</div>

</div>

<div class="mt-4">

<button class="btn btn-primary">

Save Criteria

</button>

<a href="{{ route('criteria.index') }}"
class="btn btn-secondary">

Cancel

</a>

</div>
