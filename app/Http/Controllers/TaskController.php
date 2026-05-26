<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Category;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('category');

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Pending Tasks
        $pendingTasks = (clone $query)
            ->where('status', 'Pending')
            ->get();

        // Completed Tasks
        $completedTasks = (clone $query)
            ->where('status', 'Completed')
            ->get();

        $categories = Category::all();

        return view('tasks.index', compact(
            'pendingTasks',
            'completedTasks',
            'categories'
        ));
    }

    public function create()
    {
        $categories = Category::all();

        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'due_date' => 'required|date|after_or_equal:today',
            'category_id' => 'required|exists:categories,id',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'category_id' => $request->category_id,
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task added successfully.');
    }

    public function edit(Task $task)
    {
        $categories = Category::all();

        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'due_date' => 'required|date|after_or_equal:today',
            'category_id' => 'required|exists:categories,id',
        ]);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'category_id' => $request->category_id,
        ]);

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

    public function toggle(Task $task)
    {
        $task->status =
            $task->status === 'Pending'
            ? 'Completed'
            : 'Pending';

        $task->save();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task status updated.');
    }
}