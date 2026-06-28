@extends('layouts.app')

@section('title', 'Tasks')

@section('content')

<div class="d-flex align-items-baseline gap-3 mb-4">
    <h2 style="margin:0">All Activities</h2>
    <span style="color:var(--muted); font-size:12px">{{ $tasks->total() }} total</span>
</div>
<form>
  @if ($status)
    <input type="hidden" name="status" value="{{ $status }}">
  @endif  

  <input type="text" name="searchterm" placeholder="Search tasks" value ="{{ $searchterm }}" class ="form-control mb-4">
</form>
<div class="filter-bar">
    <a href="{{ route('tasks.index') }}"
       class="pill {{ !$status ? 'active-all' : '' }}">all</a>
    <a href="{{ route('tasks.index', ['status' => 'pending']) }}"
       class="pill {{ $status === 'pending' ? 'active-pending' : '' }}">pending</a>
    <a href="{{ route('tasks.index', ['status' => 'done']) }}"
       class="pill {{ $status === 'done' ? 'active-done' : '' }}">done</a>
</div>


<div class="mb-3">
    <label class="form-label" style="font-size:10px">Filter by group:</label>
    <select class="form-select" style="max-width:220px" onchange="location.href=this.value">
        <option value="{{ route('tasks.index', array_filter(['status' => $status, 'searchterm' => $searchterm])) }}">All groups</option>
        @forelse($groups as $group)
            <option value="{{ route('tasks.index', array_filter(['status' => $status, 'searchterm' => $searchterm, 'group_id' => $group->id])) }}"
                {{ $groupId == $group->id ? 'selected' : '' }}>
                {{ $group->name }}
            </option>
        @empty
            <option value="" disabled>No groups yet</option>
        @endforelse
    </select>
</div>
<table class="task-table">
    <thead>
        <tr>
            <th>Task</th>
            <th>Status</th>
            <th>Due</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
        <tr id="task-row-{{ $task->id }}">
            <td>
                <div class="task-title">{{ $task->title }}</div>
                @if($task->description)
                    <div class="task-desc">{{ Str::limit($task->description, 70) }}</div>
                @endif
            </td>
            <td>
                <button
                    class="toggle-btn"
                    data-id="{{ $task->id }}"
                    data-url="{{ route('tasks.toggle.ajax', $task) }}"
                    onclick="toggleStatus(this)"
                    title="Click to toggle"
                >
                    <span class="status-badge status-{{ $task->status }}">
                        {{ $task->status }}
                    </span>
                </button>
            </td>
            <td>
                @if($task->duedate)
                    @php
                        $isPast = $task->duedate->isPast();
                        $isFuture = $task -> duedate-> isFuture() || $task->duedate->isToday();
                    @endphp
                    <span class="due-date {{ $task->status === 'done' ? 'due-done' : ($isPast ? 'overdue' : 'due-future') }}"
                        data-past="{{ $isPast ? 'true' : 'false' }}">
                        {{ $task->duedate->format('M j, Y') }}
                    </span>
                @else
                    <span class="due-date">—</span>
                @endif
            </td>
            <td style="text-align:right; white-space:nowrap">
                <a href="{{ route('tasks.show', $task) }}" class="btn-ghost">view</a>
                <a href="{{ route('tasks.edit', $task) }}" class="btn-ghost">edit</a>
                
                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                      class="d-inline" onsubmit="return confirm('Delete this task?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger-ghost">delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">
                <div class="empty-state">
                    <div>No Activity here</div>
                    <a href="{{ route('tasks.create') }}" style="color:var(--accent)">Create one →</a>
                </div>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@if($tasks->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $tasks->links() }}
    </div>
@endif

<script>
async function toggleStatus(btn) {
    btn.classList.add('loading');

    const url = btn.dataset.url;

    try {
        const response = await fetch(url, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        });

        const data = await response.json(); // { status: 'done' } or { status: 'pending' }

        // Update the badge
        const badge = btn.querySelector('.status-badge');
        badge.className = `status-badge status-${data.status}`;
        badge.textContent = data.status;

        const row = btn.closest('tr');
        const dueDateEl = row.querySelector('.due-date');

        // Update the Due date color depending on status and time
        if (dueDateEl) {
            const isPast = dueDateEl.dataset.past === 'true';

            if (data.status === 'done') {
                dueDateEl.className = 'due-date due-done';
            } else if (isPast) {
                dueDateEl.className = 'due-date overdue';
            } else {
                dueDateEl.className = 'due-date due-future';
            }
        }

    } catch (err) {
        console.error('Toggle failed:', err);
        alert('Something went wrong. Please refresh.');
    } finally {
        btn.classList.remove('loading');
    }
}
</script>

@endsection

