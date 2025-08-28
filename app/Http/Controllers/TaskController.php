<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function dashboard()
    {
        $tasks = Task::orderBy('id', 'desc')->get();
        return view('pages.tasks.list', compact('tasks'));
    }
    public function taskList()
    {
        $tasks = Task::orderBy('id', 'desc')->get();
        return view('pages.tasks.list', compact('tasks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'status' => 'required|in:Pending,Completed',
        ]);
        $validated['user_id'] = auth()->id();

        Task::create($validated);
        $tasks = Task::orderBy('id', 'desc')->get();

        return response()->json([
            'message' => 'Task created successfully',
            'tasks' => $tasks
        ]);
    }

    public function show($id)
    {
        $task = Task::find($id);
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        Log::info('Update request data:', $request->all());
        Log::info('Task model to be updated:', $task->toArray());

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'status' => 'required|in:Pending,Completed',
        ]);
        $validated['user_id'] = auth()->id();
        $task->update($validated);
        $tasks = Task::orderBy('id', 'desc')->get();
        return response()->json([
            'message' => 'Task updated successfully',
            'tasks' => $tasks
        ]);
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
