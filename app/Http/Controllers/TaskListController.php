<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TaskList;

class TaskListController extends Controller
{
    public function index()
    {
        $taskList = TaskList::all();
        return response()->json($taskList, 200);
    }

    public function store(Request $req)
    {
       $validatedData = $req->validate([
        'title'             => 'required|string|max:255',
        'priority'          => 'required|integer|between:1,3',
        'progress_status'   => 'required|integer|in:0,1,2',
       ]);

       $task = TaskList::create($validatedData);
       return response()->json($task, 201);
    }

    public function edit($id)
    {
        $task = TaskList::find($id);
        if(!$task){
            return response()->json(['message' => 'No data found'], 404);
        }
        return response()->json($task, 200);
    }

    public function update(Request $req, $id)
    {
        $task = TaskList::find($id);
        if(!$task){
            return response()->json(['message' => 'No data found'], 404);
        }

        $validatedData = $req->validate([
        'title'             => 'sometimes|required|string|max:255',
        'priority'          => 'sometimes|required|integer|between:1,3',
        'progress_status'   => 'sometimes|required|integer|in:0,1,2',
       ]);

       $task->update($validatedData);

       return response()->json($task, 200);
    }

    public function destroy($id)
    {
        $task = TaskList::find($id);
        if(!$task){
            return response()->json(['message' => 'No data found'], 404);
        }
        $task->delete();
        return response()->json(['message' => 'Task deleted successfully'], 200);
    }
}
