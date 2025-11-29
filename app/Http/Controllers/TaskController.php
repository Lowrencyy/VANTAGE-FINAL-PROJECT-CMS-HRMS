<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['assigner', 'assignees'])
            ->latest()
            ->get();

        $employees = User::whereIn('role', [
                User::ROLE_NORMAL_EMPLOYEE,
                User::ROLE_VISITOR,
                User::ROLE_ACCOUNTING,
                User::ROLE_HR,
                User::ROLE_EXECUTIVES,
                User::ROLE_PROJECT_MANAGER,
            ])
            ->orderBy('name')
            ->get();

        return view('tasks.index', compact('tasks', 'employees'));
    }

     public function store(Request $request)
    {
        // Validation
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'assigned_to'   => ['required', 'array', 'min:1'],      // multiple
            'assigned_to.*' => ['exists:users,id'],
            'due_date'      => ['nullable', 'date'],
            'priority'      => ['required', 'in:normal,high,urgent,very_urgent'],
        ]);

        // Gamitin ang unang napiling employee bilang "main" assignee
        $primaryAssigneeId = $data['assigned_to'][0] ?? null;

        $task = Task::create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'assigned_by' => auth()->id(),
            'assigned_to' => $primaryAssigneeId,   // ← IMPORTANT: para hindi mag-error yung column
            'progress'    => 0,
            'status'      => 'pending',
            'priority'    => $data['priority'],
            'due_date'    => $data['due_date'] ?? null,
        ]);

        // Attach multiple assignees to pivot (many-to-many)
        $task->assignees()->sync($data['assigned_to']);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'assigned_to'    => ['required', 'array', 'min:1'],
            'assigned_to.*'  => ['exists:users,id'],
            'due_date'       => ['nullable', 'date'],
            'priority'       => ['required', 'in:normal,high,urgent,very_urgent'],
            'status'         => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task->update([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'priority'    => $data['priority'],
            'status'      => $data['status'],
            'due_date'    => $data['due_date'] ?? null,
        ]);

        // Update assignees (forward / reassign multiple)
        $task->assignees()->sync($data['assigned_to']);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
