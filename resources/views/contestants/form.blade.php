<div class="mb-3">
    <label class="form-label">Contest</label>

    <select name="contest_id" class="form-select">
        @foreach($contests as $contest)
            <option value="{{ $contest->id }}"
                @selected(old('contest_id', $contestant->contest_id ?? '') == $contest->id)>
                {{ $contest->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Contestant Number</label>

    <input type="number"
           name="number"
           class="form-control"
           value="{{ old('number', $contestant->number ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Name</label>

    <input type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $contestant->name ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Second Name</label>

    <input type="text"
           name="second_name"
           class="form-control"
           value="{{ old('second_name', $contestant->second_name ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Team Name</label>

    <input type="text"
           name="team_name"
           class="form-control"
           value="{{ old('team_name', $contestant->team_name ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Gender</label>

    <select name="gender" class="form-select">
        <option value="Male" @selected(old('gender', $contestant->gender ?? '') == 'Male')>Male</option>
        <option value="Female" @selected(old('gender', $contestant->gender ?? '') == 'Female')>Female</option>
        <option value="Group" @selected(old('gender', $contestant->gender ?? '') == 'Group')>Group</option>
    </select>
</div>

<button class="btn btn-success">
    Save
</button>

<a href="{{ route('contestants.index') }}" class="btn btn-secondary">
    Cancel
</a>
