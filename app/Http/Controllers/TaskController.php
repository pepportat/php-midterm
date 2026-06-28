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
        $groupId = $request->query('group_id');
        
        // Filter task by group, status and search term in description as well as title
        $tasks = Task::where(function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('group_id')
                    ->where('user_id', auth()->id());
                })

                ->orWhereHas('group.members', function ($q) {
                    $q->where('users.id', auth()->id());
                });
            })
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($searchterm, fn($query) => $query->where(function ($q) use ($searchterm) {
                $q->where('title', 'like', "%{$searchterm}%")
                ->orWhere('description', 'like', "%{$searchterm}%");
            }))
            ->when($groupId, fn($query) => $query->where('group_id', $groupId))
            ->orderBy('duedate')
            ->paginate(5)
            ->withQueryString();
        $groups = auth()->user()->groups;     


     return view('tasks.index', compact('tasks', 'status', 'searchterm', 'groups', 'groupId'));

    }

    /**
     * Show the form for creating a new Task.
     */
    public function create()
    {
        $groups = auth()->user()->groups;
        return view('tasks.create', compact('groups'));
    }

    /**
     * Store a newly created Task in db.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,done',
            'duedate' => 'nullable|date',
            'group_id' => 'nullable|exists:groups,id',
            'attachment' => 'nullable|file|max:10240'
        ]);

        // Task::create($request->only(['title', 'description', 'status', 'duedate']));
        $taskData = collect($validated)->except('attachment')->toArray();
        $task = auth()->user()->tasks()->create($taskData);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('attachments', 'public');  // Saves to storage/app/public/attachments/
            
            $task->attachments()->create([
                'filename'  => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
        ]);
    }
        return redirect()->route('tasks.index')
                         ->with('success', 'Task created successfully!');
    }

    /**
     * Display the specified Task.
     */
    public function show(Task $task)
    {
        $this->authorize('view', $task); 
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified Task.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task); 
        $groups = auth()->user()->groups;
        return view('tasks.edit', compact('task', 'groups'));
    }

    /**
     * Update the specified Task in storage.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task); 
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,done',
            'duedate' => 'nullable|date',
            'group_id' => 'nullable|exists:groups,id', 
            'attachment' => 'nullable|file|max:10240',
        ]);

        $task->update($validated); 

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('attachments', 'public');
            
            $task->attachments()->create([
                'filename' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
            ]);
        }
        
        return redirect()->route('tasks.index')
                        ->with('success', 'Task updated successfully!');;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')
                     ->with('success', 'Task deleted.');
    }

    // public function toggle(Task $task)
    // {
    //     $this->authorize('update', $task);
    //     $task->update([
    //         'status' => $task-> status === 'pending' ? 'done' : 'pending',
    //     ]);

    //     return response()->json(['status' => $task->status]);
    // }

    public function toggleAjax(Task $task)
    {
        $this->authorize('update', $task);
        $task->update([
            'status' => $task->status === 'pending' ? 'done' : 'pending',
        ]);

        return response()->json(['status' => $task->status]);
    }
}
