<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
class TaskController extends Controller
{
    /**
     * Display a listing of the Tasks.
     */
    public function index(Request $request)
    {
        $status = $request->query('status'); 
        $searchterm = $request->query('searchterm');

        // Filter task by status and search term in description as well as title
        $tasks = Task::when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($searchterm, function ($query, $searchterm) {
                return $query->where(function ($subquery) use ($searchterm) {
                    $subquery->where('title','like','%'. $searchterm .'%')
                    ->orWhere('description','like','%'. $searchterm .'%');
                });
            })
            ->orderBy('duedate', 'asc')
            ->paginate(5)
            ->appends($request->query());

        return view('tasks.index', compact('tasks', 'status', 'searchterm')); 

    }

    /**
     * Show the form for creating a new Task.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created Task in db.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,done',
            'duedate'     => 'nullable|date',
        ]);

        Task::create($request->only(['title', 'description', 'status', 'duedate']));

        // Redirect with flash message — like TempData["Success"]
        return redirect()->route('tasks.index')
                         ->with('success', 'Task created successfully!');
    }

    /**
     * Display the specified Task.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified Task.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }
    /**
     * Update the specified Task in storage.
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,done',
            'duedate'     => 'nullable|date',
        ]);

        $task->update($request->only(['title', 'description', 'status', 'duedate']));

        return redirect()->route('tasks.index')
                         ->with('success', 'Task updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
                         ->with('success', 'Task deleted.');
    }

    public function toggle(Task $task)
    {
        $task->update([
            'status' => $task-> status === 'pending' ? 'done' : 'pending',
        ]);

        return response()->json(['status' => $task->status]);
    }

    public function toggleAjax(Task $task)
    {
        $task->update([
            'status' => $task->status === 'pending' ? 'done' : 'pending',
        ]);
        // Like: return Ok(new { status = task.Status }) in C#
        return response()->json(['status' => $task->status]);
    }
}
