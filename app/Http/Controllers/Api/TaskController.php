<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        $query = Task::query()->with('user');

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $tasks = TaskResource::collection($query->orderByDesc('id')->get());

        return response()->json([
            'status' => true,
            'tasks' => $tasks,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        $task->load('user');

        return response()->json([
            'status' => true,
            'message' => 'Task Created Successfully',
            'task' => new TaskResource($task),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        $task->load('user');

        return response()->json([
            'status' => true,
            'task' => new TaskResource($task),
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        if ($request->user()->role === 'admin') {
            $payload = [
                'user_id' => $request->user_id,
                'title' => $request->title,
                'description' => $request->description,
                'due_date' => $request->due_date,
            ];
            if ($request->filled('status')) {
                $payload['status'] = $request->status;
            }
            $task->update($payload);
        } else {
            $task->update(['status' => $request->status]);
        }

        $task->load('user');

        return response()->json([
            'status' => true,
            'message' => 'Task Update Successfully',
            'task' => new TaskResource($task),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return response()->noContent();
    }
}
