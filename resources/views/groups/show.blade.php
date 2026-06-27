@extends('layouts.app')

@section('title', $group->name)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="{{ route('groups.index') }}" style="color:var(--muted); text-decoration:none">back</a>
        <h2>{{ $group->name }}</h2>
        @if($group->description)
            <p style="color:var(--muted); margin:0">{{ $group->description }}</p>
        @endif
    </div>

    @can('update', $group)
        <a href="{{ route('groups.edit', $group) }}" class="btn-ghost">edit</a>
    @endcan
</div>

<div class="form-card mb-4">
    <h3 style="margin-bottom:1rem; font-weight:300">Members ({{ $members->count() }})</h3>

    <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:1rem">
        @forelse($members as $member)
            <div style="background:var(--surface2); padding:6px 10px; border-radius:4px; font-size:12px">
                {{ $member->name }}
                @can('update', $group)
                    @if($member->id !== auth()->id())
                        <form action="{{ route('groups.removeMember', [$group, $member]) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="member-remove" title="Remove member">x</button>
                        </form>
                    @endif
                @endcan
            </div>
        @empty
            <span class="text-muted">No members yet</span>
        @endforelse
    </div>

    @can('update', $group)
        <form action="{{ route('groups.addMember', $group) }}" method="POST" class="d-flex gap-2" style="margin-top:1rem">
            @csrf
            <select name="user_id" class="form-select" style="max-width:240px" required>
                <option value="">Add member...</option>
                @foreach(\App\Models\User::where('id', '!=', auth()->id())->orderBy('name')->get() as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-accent">Add</button>
        </form>
    @endcan
</div>

<h3 style="margin-bottom:1rem; font-weight:300">Tasks ({{ $tasks->total() }})</h3>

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
            <tr>
                <td>
                    <div class="task-title">{{ $task->title }}</div>
                    @if($task->description)
                        <div class="task-desc">{{ Str::limit($task->description, 70) }}</div>
                    @endif
                </td>
                <td>
                    <button class="toggle-btn" data-url="{{ route('tasks.toggle.ajax', $task) }}" onclick="toggleStatus(this)">
                        <span class="status-badge status-{{ $task->status }}">{{ $task->status }}</span>
                    </button>
                </td>
                <td>
                    @if($task->duedate)
                        <span class="due-date {{ $task->status === 'done' ? 'due-done' : ($task->duedate->isPast() ? 'overdue' : 'due-future') }}"
                              data-past="{{ $task->duedate->isPast() ? 'true' : 'false' }}">
                            {{ $task->duedate->format('M j, Y') }}
                        </span>
                    @else
                        <span class="due-date">-</span>
                    @endif
                </td>
                <td style="text-align:right">
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}" class="btn-ghost">edit</a>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">No tasks in this group</td>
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

    try {
        const response = await fetch(btn.dataset.url, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        });

        const data = await response.json();
        const badge = btn.querySelector('.status-badge');
        badge.className = `status-badge status-${data.status}`;
        badge.textContent = data.status;

        const dueDateEl = btn.closest('tr').querySelector('.due-date');
        if (dueDateEl) {
            const isPast = dueDateEl.dataset.past === 'true';
            dueDateEl.className = data.status === 'done'
                ? 'due-date due-done'
                : (isPast ? 'due-date overdue' : 'due-date due-future');
        }
    } catch (err) {
        alert('Something went wrong. Please refresh.');
    } finally {
        btn.classList.remove('loading');
    }
}
</script>
@endsection
