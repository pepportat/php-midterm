@if($errors->any())
    <div class="alert-danger-custom">
        <ul class="mb-0" style="padding-left:1rem">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Group Name *</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $group->name ?? '') }}" placeholder="e.g., Beach Hangout" required>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3"
              placeholder="What's this group for?">{{ old('description', $group->description ?? '') }}</textarea>
</div>
