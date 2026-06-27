<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskControllerApi extends Controller
{
    // GET /api/tasks - List all user's tasks
    public function index(Request $request)
    {
        $tasks = auth()->user()->tasks()
            ->with('attachments')
            ->orderBy('duedate', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'count' => $tasks->count(),
        ]);
    }

    // GET /api/tasks/{id} - Get single task
    public function show(Task $task)
    {
        $this->authorize('view', $task);

        return response()->json([
            'success' => true,
            'data' => $task->load('attachments'),
        ]);
    }

    // POST /api/tasks - Create task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,done',
            'duedate'     => 'nullable|date',
            'group_id'    => 'nullable|exists:groups,id',
        ]);

        $task = auth()->user()->tasks()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task,
        ], 201); // 201 = Created
    }

    // PUT /api/tasks/{id} - Update task
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,done',
            'duedate'     => 'nullable|date',
            'group_id'    => 'nullable|exists:groups,id',
        ]);

        $task->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => $task,
        ]);
    }

    // DELETE /api/tasks/{id} - Delete task
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully',
        ]);
    }

    // PATCH /api/tasks/{id}/toggle - Toggle status
    public function toggle(Task $task)
    {
        $this->authorize('update', $task);

        $task->update([
            'status' => $task->status === 'pending' ? 'done' : 'pending',
        ]);

        return response()->json([
            'success' => true,
            'data' => $task,
        ]);
    }
}