<div class="mb-3">
    <label class="form-label">Contest</label>

    <select name="contest_id" class="form-select" required>
        <option value="">-- Select Contest --</option>

        @foreach($contests as $contest)
            <option value="{{ $contest->id }}"
                {{ old('contest_id', $judge->contest_id ?? '') == $contest->id ? 'selected' : '' }}>
                {{ $contest->name }}
            </option>
        @endforeach
    </select>

    @error('contest_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Judge Name</label>

    <input
        type="text"
        name="name"
        class="form-control"
        value="{{ old('name', $judge->name ?? '') }}"
        required>

    @error('name')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

@if(isset($judge))
<div class="mb-3">
    <label class="form-label">Access Code</label>

    <input
        type="text"
        class="form-control"
        value="{{ $judge->access_code }}"
        readonly>
</div>
@endif

<button type="submit" class="btn btn-success">
    Save
</button>

<a href="{{ route('judges.index') }}" class="btn btn-secondary">
    Cancel
</a>
