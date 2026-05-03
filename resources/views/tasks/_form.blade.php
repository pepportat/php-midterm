{{-- Validation errors — like ModelState in ASP.NET --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Title *</label>
    {{-- old() is like ModelState re-population after failed POST --}}
    <input type="text" name="title" class="form-control"
           value="{{ old('title', $task->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $task->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="pending" {{ old('status', $task->status ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="done"    {{ old('status', $task->status ?? '') === 'done'    ? 'selected' : '' }}>Done</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Due Date</label>
    <input type="date" name="duedate" class="form-control"
           value="{{ old('duedate', isset($task) && $task->duedate ? $task->duedate->format('Y-m-d') : '') }}">
</div>