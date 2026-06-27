@extends('layouts.app')

@section('title', 'Edit Group')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('groups.show', $group) }}" style="color:var(--muted); text-decoration:none">back</a>
    <h2 style="margin:0">Edit hangout group</h2>
</div>

<div class="form-card">
    <form action="{{ route('groups.update', $group) }}" method="POST">
        @csrf
        @method('PUT')
        @include('groups._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn-accent">Update group</button>
            <a href="{{ route('groups.show', $group) }}" class="btn-ghost">cancel</a>
        </div>
    </form>
</div>
@endsection
