@extends('layouts.app')
@section('title', 'Edit Task')
@section('content')
<h2>Edit Activity</h2>
<!-- <form action="{{ route('tasks.update', $task) }}" method="POST"> -->
    <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data">

    @csrf @method('PUT')
    @include('tasks._form')
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-warning">Update</button>
</form>
@endsection