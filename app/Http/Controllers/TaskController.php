<?php

namespace App\Http\Controllers;

use App\Models\Task;

class TaskController extends Controller{
    public function taskList()
    {
        $tasks = Task::all();
		// dd($tasks);
        return view('pages.tasks.list', compact('tasks'));
    }
}