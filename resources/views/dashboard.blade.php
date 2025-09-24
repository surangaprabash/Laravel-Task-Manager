@extends('layouts.app')

@section('content')
<div class="mb-5 text-center">
    <h1 class="display-5 fw-bold text-primary">My Tasks</h1>
    <p class="lead text-secondary">
        Manage your tasks efficiently. Create, view, update, and delete tasks easily.
    </p>
    <a href="{{ route('tasks.create') }}" class="mt-3 btn btn-success btn-lg">
        <i class="fa-solid fa-plus me-1"></i> Create New Task
    </a>
</div>

@php
    $tasks = \App\Models\Task::where('user_id', auth()->id())->latest()->get();
@endphp

@if($tasks->count())
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($tasks as $task)
            <div class="col">
                <div class="border-0 shadow-sm card card-hover h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $task->title }}</h5>
                        <p class="card-text text-muted">{{ $task->description }}</p>
                        <span class="badge 
                            @if($task->status === 'pending') bg-warning text-dark
                            @else bg-success @endif">
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                    <div class="gap-2 bg-transparent border-0 card-footer d-flex justify-content-end">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fa-solid fa-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center alert alert-info">
        <i class="fa-solid fa-info-circle me-1"></i> You have no tasks yet. Click "Create New Task" to get started!
    </div>
@endif
@endsection
