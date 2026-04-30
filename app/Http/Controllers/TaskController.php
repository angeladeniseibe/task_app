<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        // only logged-in user's tasks
        $tasks = auth()->user()->tasks()->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        auth()->user()->tasks()->create([
            'title' => $request->title,
            'is_done' => false
        ]);

        return redirect()->back();
    }

    public function update($id)
    {
        $task = Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $task->is_done = !$task->is_done;
        $task->save();

        return redirect()->back();
    }

    public function destroy($id)
    {
        Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect()->back();
    }
}