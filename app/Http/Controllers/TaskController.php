<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        try {
            $tasks = Task::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();
            
            $stats = [
                'total' => $tasks->count(),
                'pending' => $tasks->where('status', 'pending')->count(),
                'in_progress' => $tasks->where('status', 'in_progress')->count(),
                'completed' => $tasks->where('status', 'completed')->count(),
            ];

            return view('dashboard', compact('tasks', 'stats'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error loading tasks: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date|after_or_equal:today',
        ]);

        try {
            Task::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'priority' => $validated['priority'],
                'due_date' => $validated['due_date'],
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('dashboard')->with('success', 'Task created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error creating task: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $task = Task::findOrFail($id);
            
            // Check if user can view the task
            if ($task->user_id !== Auth::id()) {
                return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
            }
            
            return view('tasks.show', compact('task'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Task not found.');
        }
    }

    public function edit($id)
    {
        try {
            $task = Task::findOrFail($id);
            
            // Check if user can update the task
            if ($task->user_id !== Auth::id()) {
                return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
            }
            
            return view('tasks.edit', compact('task'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Task not found.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $task = Task::findOrFail($id);
            
            // Check if user can update the task
            if ($task->user_id !== Auth::id()) {
                return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:pending,in_progress,completed',
                'priority' => 'required|in:low,medium,high',
                'due_date' => 'nullable|date',
            ]);

            $task->update($validated);

            return redirect()->route('dashboard')->with('success', 'Task updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error updating task: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $task = Task::findOrFail($id);
            
            // Check if user can delete the task
            if ($task->user_id !== Auth::id()) {
                return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
            }
            
            $task->delete();

            return redirect()->route('dashboard')->with('success', 'Task deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Error deleting task: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $task = Task::findOrFail($id);
            
            // Check if user can update the task
            if ($task->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Unauthorized access.'
                ], 403);
            }

            $validated = $request->validate([
                'status' => 'required|in:pending,in_progress,completed'
            ]);

            $task->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true, 
                'message' => 'Status updated successfully!',
                'status' => $validated['status']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error updating status: ' . $e->getMessage()
            ], 500);
        }
    }
}