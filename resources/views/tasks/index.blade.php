@extends('layouts.app')

@section('content')
<div class="shadow-sm card rounded-3">
    <div class="card-body">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold text-primary">My Tasks</h2>
            <a href="{{ route('tasks.create') }}" class="btn btn-success">
                <i class="fa-solid fa-plus me-1"></i> Add New Task
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($task->description, 50) }}</td>
                            <td>
                                <span class="badge 
                                    @if($task->status === 'done') bg-success
                                    @else bg-warning text-dark @endif">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </td>
                            <td>{{ $task->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary me-1">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fa-solid fa-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-muted">
                                <i class="fa-solid fa-info-circle me-1"></i> No tasks yet — create one!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
        <div class="mt-3 d-flex justify-content-center">
            {{ $tasks->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
