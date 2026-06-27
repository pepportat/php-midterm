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
<div class="mb-3">
    <label class="form-label">Group (Optional)</label>
    <select name="group_id" class="form-select">
        <option value="">Not assigned to a group</option>
        @forelse($groups as $group)
            <option value="{{ $group->id }}"
                {{ old('group_id', $task->group_id ?? '') == $group->id ? 'selected' : '' }}>
                {{ $group->name }}
            </option>
        @empty
            <option value="" disabled>No groups available</option>
        @endforelse
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Attachment (Optional)</label>
    <input type="file" name="attachment" class="form-control" 
           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt">
    <small style="color:var(--muted)">PDF, Word, .txt or Image files</small>
</div>
