<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks =  Cache::rememberForever('tasks', fn() => [
            [
                'id' => 1,
                'title' => 'Set up project repository',
                'status' => 'done',
                'priority' => 'high',
            ],
            [
                'id' => 2,
                'title' => 'Create task API endpoints',
                'status' => 'in_progress',
                'priority' => 'high',
            ],
            [
                'id' => 3,
                'title' => 'Build task list component',
                'status' => 'todo',
                'priority' => 'medium',
            ],
            [
                'id' => 4,
                'title' => 'Write unit tests',
                'status' => 'todo',
                'priority' => 'low',
            ],
            [
                'id' => 5,
                'title' => 'dont write anything',
                'status' => 'nope',
                'priority' => 'highest',
            ],
        ]);

        return response()->json([
            'message' => "Tasks Fetched!",
            'data' => $tasks,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:100',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:todo,in_progress,done'
        ]);

        $tasks = Cache::get('tasks', []);
        $id = (collect($tasks)->max('id') ?? 0) + 1;

        $newTask = [
            'id' => $id,
            'title' => $validated['title'],
            'status' => $validated['status'],
            'priority' => $validated['priority'],
        ];

        $task[] = $newTask;

        Cache::put('tasks', $task);
        return response()->json([
            'data' => $newTask
        ], 201);
    } 

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $tasks = Cache::get('tasks', []);
        $tasks = array_values(array_filter($tasks, fn(array $task) => $task['id'] !== $id));
        Cache::put('tasks', $tasks);

        return response()->noContent();
    }  

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }
}
