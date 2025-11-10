<?php

namespace App\Http\Controllers;

use App\Models\Column;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks for a given column.
     */
    public function index($columnId)
    {
        $column = Column::where('id', $columnId)
            ->whereHas('board', fn ($q) => $q->where('user_id', Auth::id()))
            ->firstOrFail();

        return response()->json($column->tasks()->orderBy('position')->get());
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request, $columnId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high',
            'position' => 'nullable|integer',
        ]);

        $column = Column::where('id', $columnId)
            ->whereHas('board', fn ($q) => $q->where('user_id', Auth::id()))
            ->firstOrFail();

        $task = $column->tasks()->create([
            ...$validated,
            'position' => $validated['position'] ?? $column->tasks()->count(),
        ]);

        return response()->json($task, 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        $this->authorizeTask($task);

        return response()->json($task);
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high',
            'position' => 'sometimes|integer',
            'column_id' => 'sometimes|exists:columns,id',
        ]);

        $task->update($validated);

        return response()->json($task);
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        $task->delete();

        return response()->json(null, 204);
    }

    /**
     * Ensure the task belongs to the authenticated user's board.
     */
    private function authorizeTask(Task $task)
    {
        if ($task->column->board->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
