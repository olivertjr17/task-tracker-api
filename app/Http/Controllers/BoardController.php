<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BoardController extends Controller
{
    /**
     * Display a listing of the user's boards.
     */
    public function index()
    {
        return response()->json(
            Auth::user()->boards()->latest()->get()
        );
    }

    /**
     * Store a newly created board.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $board = Board::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
        ]);

        return response()->json($board, 201);
    }

    /**
     * Display the specified board.
     */
    public function show(Board $board)
    {
        $this->authorizeBoard($board);

        return response()->json($board);
    }

    /**
     * Update the specified board.
     */
    public function update(Request $request, Board $board)
    {
        $this->authorizeBoard($board);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $board->update($validated);

        return response()->json($board);
    }

    /**
     * Remove the specified board.
     */
    public function destroy(Board $board)
    {
        $this->authorizeBoard($board);

        $board->delete();

        return response()->json(null, 204);
    }

    /**
     * Ensure the board belongs to the authenticated user.
     */
    private function authorizeBoard(Board $board)
    {
        if ($board->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
