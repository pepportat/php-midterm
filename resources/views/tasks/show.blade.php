@extends('layouts.app')

@section('title', $task->title)

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('tasks.index') }}" style="color:var(--muted); text-decoration:none">← back</a>
    <h2 style="margin:0">{{ $task->title }}</h2>
</div>

<div class="form-card">
    <p><strong>Description:</strong> {{ $task->description ?? 'None' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($task->status) }}</p>
    <p><strong>Due Date:</strong> {{ $task->duedate ? $task->duedate->format('M j, Y') : 'None' }}</p>
    
    {{-- Attachments --}}
    @if($task->attachments->count())
        <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid var(--border);">
            <h4 style="margin-bottom:1rem;">Attachments</h4>
            @foreach($task->attachments as $attachment)
                <div style="margin-bottom:0.5rem;">
                    <a href="{{ Storage::url($attachment->file_path) }}" 
                       target="_blank"
                       style="color:var(--accent); text-decoration:none;">
                        📎 {{ $attachment->filename }}
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection