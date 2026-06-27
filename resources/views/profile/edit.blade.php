@extends('layouts.app')

@section('title', 'Profile')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('tasks.index') }}" style="color:var(--muted); text-decoration:none">← back</a>
    <h2 style="margin:0">Profile</h2>
</div>

<div class="form-card">
    @include('profile.partials.update-profile-information-form')
</div>

<div class="form-card" style="margin-top:2rem;">
    @include('profile.partials.update-password-form')
</div>

<div class="form-card" style="margin-top:2rem;">
    @include('profile.partials.delete-user-form')
</div>

@endsection