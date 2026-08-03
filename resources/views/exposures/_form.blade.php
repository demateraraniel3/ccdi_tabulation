@csrf

<div class="mb-3">
    <label class="form-label">Contest</label>

    <select name="contest_id" class="form-select" required>

        <option value="">Select Contest</option>

        @foreach($contests as $contest)

        <option value="{{ $contest->id }}"
            {{ old('contest_id', $exposure->contest_id ?? '') == $contest->id ? 'selected' : '' }}>
            {{ $contest->name }}
        </option>

        @endforeach

    </select>

</div>

<div class="mb-3">

<label class="form-label">Exposure Name</label>

<input type="text"
name="name"
class="form-control"
value="{{ old('name',$exposure->name ?? '') }}"
required>

</div>

<div class="row">

<div class="col-md-4">

<label class="form-label">Order</label>

<input type="number"
name="order"
class="form-control"
value="{{ old('order',$exposure->order ?? 1) }}"
required>

</div>

<div class="col-md-4">

<label class="form-label">Carry Percentage</label>

<input type="number"
step="0.01"
name="carry_percentage"
class="form-control"
value="{{ old('carry_percentage',$exposure->carry_percentage ?? 0) }}"
required>

</div>

<div class="col-md-4">

<label class="form-label">Top N</label>

<input type="number"
name="top_n"
class="form-control"
value="{{ old('top_n',$exposure->top_n ?? '') }}">

</div>

</div>

<div class="form-check mt-3">

<input
class="form-check-input"
type="checkbox"
name="is_final"
value="1"
{{ old('is_final',$exposure->is_final ?? false) ? 'checked' : '' }}>

<label class="form-check-label">

Final Round

</label>

</div>

<div class="mt-4">

<button class="btn btn-primary">

<i class="bi bi-save"></i>

Save Exposure

</button>

<a href="{{ route('exposures.index') }}"
class="btn btn-secondary">

Cancel

</a>

</div>
