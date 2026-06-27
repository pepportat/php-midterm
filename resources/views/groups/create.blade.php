@extends('layouts.app')

@section('title', 'New Group')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('groups.index') }}" style="color:var(--muted); text-decoration:none">back</a>
    <h2 style="margin:0">Create hangout group</h2>
</div>

<div class="form-card">
    <form action="{{ route('groups.store') }}" method="POST">
        @csrf
        @include('groups._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn-accent">Create group</button>
            <a href="{{ route('groups.index') }}" class="btn-ghost">cancel</a>
        </div>
    </form>
</div>
@endsection
