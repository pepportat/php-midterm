<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = Group::with(['members', 'tasks'])
            ->where('user_id', auth()->id())
            ->orWhereHas('members', fn($query) => $query->where('users.id', auth()->id()))
            ->paginate(10);

        return view('groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $group = Group::create($validated + ['user_id' => auth()->id()]);
        $group->members()->syncWithoutDetaching([auth()->id()]);

        return redirect()->route('groups.index')
                         ->with('success', 'Group created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        $this->authorize('view', $group);

        $tasks = $group->tasks()
            ->orderBy('duedate', 'asc')
            ->paginate(5);

        $members = $group->members;

        return view('groups.show', compact('group', 'tasks', 'members'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group $group)
    {
        $this->authorize('update', $group);

        return view('groups.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Group $group)
    {
        $this->authorize('update', $group);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $group->update($validated);

        return redirect()->route('groups.show', $group)
                         ->with('success', 'Group updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        $this->authorize('delete', $group);
        $group->delete();

        return redirect()->route('groups.index')
                         ->with('success', 'Group deleted.');
    }

    public function addMember(Request $request, Group $group)
    {
        $this->authorize('update', $group);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $group->members()->syncWithoutDetaching([$validated['user_id']]);

        return redirect()->back()->with('success', 'Member added.');
    }

    public function removeMember(Group $group, User $user)
    {
        $this->authorize('update', $group);
        $group->members()->detach($user->id);

        return redirect()->back()->with('success', 'Member removed.');
    }
}

