<div class="form-group">
    <label for="name">Course Name</label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $course->name ?? '') }}"
    >
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label for="duration">Duration (weeks)</label>
    <input
        type="number"
        id="duration"
        name="duration"
        min="1"
        value="{{ old('duration', $course->duration ?? '') }}"
    >
</div>

<div class="form-group">
    <label for="fee">Fee</label>
    <input
        type="number"
        id="fee"
        name="fee"
        step="0.01"
        min="0"
        value="{{ old('fee', $course->fee ?? '') }}"
    >
</div>

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    @php($selectedDifficulty = old('difficulty', $course->difficulty ?? ''))
    <select id="difficulty" name="difficulty">
        <option value="">-- Select Difficulty --</option>
        @foreach($difficulties as $difficulty)
            <option value="{{ $difficulty }}" @selected($selectedDifficulty === $difficulty)>
                {{ $difficulty }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">
    <label class="checkbox-label" for="is_active">
        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            @checked((bool) old('is_active', $course->is_active ?? true))
        >
        Active Course
    </label>
</div>
