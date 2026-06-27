@extends('layouts.app')

@section('title', 'Groups')

@section('content')
<div class="d-flex align-items-baseline gap-3 mb-4">
    <h2 style="margin:0">Hangout Groups</h2>
    <a href="{{ route('groups.create') }}" class="btn-accent">+ New group</a>
</div>

<div class="table-container">
    <table class="task-table">
        <thead>
            <tr>
                <th>Group Name</th>
                <th>Members</th>
                <th>Tasks</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($groups as $group)
                <tr>
                    <td>
                        <a href="{{ route('groups.show', $group) }}" style="color:var(--accent); text-decoration:none">
                            <strong>{{ $group->name }}</strong>
                        </a>
                        <div class="task-desc">{{ Str::limit($group->description, 60) }}</div>
                    </td>
                    <td>{{ $group->members->count() }} members</td>
                    <td>{{ $group->tasks->count() }} tasks</td>
                    <td style="text-align:right; white-space:nowrap">
                        @can('update', $group)
                            <a href="{{ route('groups.edit', $group) }}" class="btn-ghost">edit</a>
                            <form action="{{ route('groups.destroy', $group) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this group?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-ghost">delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No groups yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($groups->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $groups->links() }}
    </div>
@endif
@endsection
