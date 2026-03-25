<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display all tasks.
     * GET /tasks
     */
    public function index(Request $request): View
    {
        $filter = $request->get('filter', 'all');

        $tasks = match ($filter) {
            'pending'   => Task::pending()->orderBy('priority', 'desc')->orderBy('created_at', 'desc')->get(),
            'completed' => Task::completed()->orderBy('updated_at', 'desc')->get(),
            default     => Task::orderBy('is_completed')->orderBy('priority', 'desc')->orderBy('created_at', 'desc')->get(),
        };

        $stats = [
            'total'     => Task::count(),
            'pending'   => Task::pending()->count(),
            'completed' => Task::completed()->count(),
        ];

        return view('tasks.index', compact('tasks', 'filter', 'stats'));
    }

    /**
     * Show form to create a new task.
     * GET /tasks/create
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Store a new task in the database.
     * POST /tasks
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date|after_or_equal:today',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Show form to edit an existing task.
     * GET /tasks/{task}/edit
     */
    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update an existing task.
     * PUT /tasks/{task}
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string|max:1000',
            'priority'     => 'required|in:low,medium,high',
            'due_date'     => 'nullable|date',
            'is_completed' => 'boolean',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Toggle task completion status.
     * PATCH /tasks/{task}/toggle
     */
    public function toggle(Task $task): RedirectResponse
    {
        $task->update(['is_completed' => !$task->is_completed]);

        $message = $task->is_completed ? 'Task marked as complete!' : 'Task marked as pending!';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Delete a task.
     * DELETE /tasks/{task}
     */
    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    /**
     * Delete all completed tasks.
     * DELETE /tasks/completed
     */
    public function clearCompleted(): RedirectResponse
    {
        $count = Task::completed()->count();
        Task::completed()->delete();

        return redirect()->route('tasks.index')
            ->with('success', "{$count} completed task(s) deleted!");
    }
}