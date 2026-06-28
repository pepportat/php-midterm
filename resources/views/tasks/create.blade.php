@extends('layouts.app')
@section('title', 'New Task')
@section('content')
<h2>Add Activity</h2>
<form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('tasks._form')
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">Create</button>
</form>
@endsection