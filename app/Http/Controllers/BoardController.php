<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Project;
use App\Http\Requests\Board\InsertBoardRequest;
use App\Http\Requests\Board\EditBoardRequest;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::with('project')->get();
        $projects = Project::all();
        
        return view('dashboard.project.board.index', compact('boards', 'projects'));
    }

    public function insert(InsertBoardRequest $request)
    {
        Board::create($request->validated());

        return redirect()->back()->with('success', 'created data successfully');
    }

    public function update(EditBoardRequest $request, Board $board)
    {
        $board->update($request->validated());

        return redirect()->back()->with('success', 'updated data successfully');
    }

    public function destroy(Board $board)
    {
        $board->delete();

        return response()->json([
            'message' => 'deleted data successfully'
        ]);
    }
} 