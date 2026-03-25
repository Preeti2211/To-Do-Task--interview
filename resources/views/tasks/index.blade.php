@extends('layouts.app')

@section('title', 'My Tasks — TaskFlow')

@section('content')

{{-- ── Stats row ── --}}
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="stat-card bg-white text-center shadow-sm">
            <div class="fw-bold fs-2 text-primary">{{ $stats['total'] }}</div>
            <div class="text-muted small">Total</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card bg-white text-center shadow-sm">
            <div class="fw-bold fs-2" style="color:#f59e0b">{{ $stats['pending'] }}</div>
            <div class="text-muted small">Pending</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card bg-white text-center shadow-sm">
            <div class="fw-bold fs-2 text-success">{{ $stats['completed'] }}</div>
            <div class="text-muted small">Done</div>
        </div>
    </div>
</div>

{{-- ── Filter pills + clear button ── --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div class="d-flex gap-2">
        <a href="{{ route('tasks.index') }}"
           class="filter-pill {{ $filter === 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('tasks.index', ['filter' => 'pending']) }}"
           class="filter-pill {{ $filter === 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('tasks.index', ['filter' => 'completed']) }}"
           class="filter-pill {{ $filter === 'completed' ? 'active' : '' }}">Completed</a>
    </div>

    @if($stats['completed'] > 0)
    <form action="{{ route('tasks.clear-completed') }}" method="POST"
          onsubmit="return confirm('Delete all completed tasks?')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger btn-sm rounded-pill">
            <i class="bi bi-trash me-1"></i>Clear Completed
        </button>
    </form>
    @endif
</div>

{{-- ── Task list ── --}}
@forelse($tasks as $task)
<div class="task-card mb-2 p-3 {{ $task->is_completed ? 'completed' : '' }}">
    <div class="d-flex align-items-start gap-3">

        {{-- Toggle button --}}
        <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="mt-1">
            @csrf @method('PATCH')
            <button type="submit"
                    class="btn-check-circle {{ $task->is_completed ? 'done' : '' }}"
                    title="{{ $task->is_completed ? 'Mark pending' : 'Mark complete' }}">
                @if($task->is_completed)
                    <i class="bi bi-check2" style="font-size:.85rem"></i>
                @endif
            </button>
        </form>

        {{-- Task body --}}
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="task-title fw-semibold">{{ $task->title }}</span>
                <span class="badge badge-{{ $task->priority }} px-2 py-1 rounded-pill small">
                    {{ ucfirst($task->priority) }}
                </span>
                @if($task->is_completed)
                    <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill small">
                        <i class="bi bi-check2 me-1"></i>Done
                    </span>
                @endif
            </div>

            @if($task->description)
                <p class="text-muted small mb-1">{{ $task->description }}</p>
            @endif

            <div class="d-flex flex-wrap gap-3 text-muted" style="font-size:.78rem">
                <span><i class="bi bi-calendar3 me-1"></i>
                    {{ $task->created_at->format('M d, Y') }}
                </span>
                @if($task->due_date)
                    <span class="{{ $task->due_date->isPast() && !$task->is_completed ? 'text-danger fw-semibold' : '' }}">
                        <i class="bi bi-clock me-1"></i>Due {{ $task->due_date->format('M d, Y') }}
                        @if($task->due_date->isPast() && !$task->is_completed)
                            <span class="badge bg-danger-subtle text-danger ms-1">Overdue</span>
                        @endif
                    </span>
                @endif
            </div>
        </div>

        {{-- Action buttons --}}
        <div class="d-flex gap-1 flex-shrink-0">
            <a href="{{ route('tasks.edit', $task) }}"
               class="btn btn-sm btn-outline-secondary rounded-3"
               title="Edit">
                <i class="bi bi-pencil"></i>
            </a>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                  onsubmit="return confirm('Delete this task?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger rounded-3" title="Delete">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>

    </div>
</div>
@empty
<div class="empty-state bg-white rounded-4 shadow-sm">
    <div class="empty-icon">📋</div>
    <h5 class="fw-semibold text-slate-600">No tasks found</h5>
    <p class="text-muted small">
        @if($filter === 'completed') No completed tasks yet.
        @elseif($filter === 'pending') All caught up! 🎉
        @else Start by creating your first task.
        @endif
    </p>
    @if($filter === 'all')
        <a href="{{ route('tasks.create') }}" class="btn btn-primary rounded-pill mt-2">
            <i class="bi bi-plus-lg me-1"></i>Create Task
        </a>
    @endif
</div>
@endforelse

@endsection