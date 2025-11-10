<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Column;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ColumnController extends Controller
{
    /**
     * Display a listing of columns for a given board.
     */
    public function index($boardId)
    {
        $board = Board::where('id', $boardId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json($board->columns()->orderBy('position')->get());
    }

    /**
     * Store a newly created column in storage.
     */
    public function store(Request $request, $boardId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|integer',
        ]);

        $board = Board::where('id', $boardId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $column = $board->columns()->create([
            'name' => $validated['name'],
            'position' => $validated['position'] ?? $board->columns()->count(),
        ]);

        return response()->json($column, 201);
    }

    /**
     * Display the specified column.
     */
    public function show(Column $column)
    {
        $this->authorizeColumn($column);

        return response()->json($column);
    }

    /**
     * Update the specified column.
     */
    public function update(Request $request, Column $column)
    {
        $this->authorizeColumn($column);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'position' => 'sometimes|integer',
        ]);

        $column->update($validated);

        return response()->json($column);
    }

    /**
     * Remove the specified column from storage.
     */
    public function destroy(Column $column)
    {
        $this->authorizeColumn($column);

        $column->delete();

        return response()->json(null, 204);
    }

    /**
     * Ensure the column belongs to the authenticated user's board.
     */
    private function authorizeColumn(Column $column)
    {
        if ($column->board->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
