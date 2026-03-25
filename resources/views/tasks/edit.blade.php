@extends('layouts.app')

@section('title', 'Edit Task — TaskFlow')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <div class="d-flex align-items-center gap-2 mb-4">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="mb-0 fw-bold">Edit Task</h4>
        </div>

        <div class="card form-card">
            <div class="card-body p-4">
                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Task Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $task->title) }}"
                               autofocus>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea id="description" name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        {{-- Priority --}}
                        <div class="col-6">
                            <label for="priority" class="form-label fw-semibold">Priority</label>
                            <select id="priority" name="priority"
                                    class="form-select @error('priority') is-invalid @enderror">
                                <option value="low"    {{ old('priority', $task->priority) === 'low'    ? 'selected' : '' }}>🟢 Low</option>
                                <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                                <option value="high"   {{ old('priority', $task->priority) === 'high'   ? 'selected' : '' }}>🔴 High</option>
                            </select>
                        </div>

                        {{-- Due Date --}}
                        <div class="col-6">
                            <label for="due_date" class="form-label fw-semibold">Due Date</label>
                            <input type="date" id="due_date" name="due_date"
                                   class="form-control @error('due_date') is-invalid @enderror"
                                   value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
                        </div>
                    </div>

                    {{-- Mark as completed toggle --}}
                    <div class="mb-4 p-3 bg-light rounded-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_completed"
                                   name="is_completed" value="1"
                                   {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_completed">
                                Mark as Completed
                            </label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bi bi-save me-2"></i>Save Changes
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>

                {{-- Danger zone --}}
                <hr class="my-4">
                <div class="p-3 border border-danger-subtle rounded-3 bg-danger-subtle">
                    <p class="text-danger fw-semibold small mb-2"><i class="bi bi-exclamation-triangle me-1"></i>Danger Zone</p>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                          onsubmit="return confirm('Permanently delete this task?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>Delete Task
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection