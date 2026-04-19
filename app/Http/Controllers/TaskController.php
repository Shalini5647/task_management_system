<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;


use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function store(Request $request){
        $user = auth()->user();
       

        $request->validate([
            'title'=>'required',
            'description'=>'nullable',
            'status'=>'required'

        ]);

        $user = auth()->user();

        if(!$user){
            return response()->json([
                'message'=>'Unauthorized',
                ], 401);
              }

        $task = Task::create([
            'user_id'=>$user->id,
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status
        ]);

        return response()->json([
            'message'=>'Task Created',
            'data'=> $task
        ]);
    }

    public function index(){
        $task = auth()->user()->tasks;
        return response()->json($task);
    }

    public function update(Request $request ,$id){
      $task = Task::findorFail($id);
        $task->update($request->all());
        return response()->json($task);


    }

    // public function destroy($id){
    //     $task = Task::findorFail($id);
    //     $task->delete();

    //     return response()->json([
    //         'message'=>"Task Deleted"
    //     ]);
    // }

    public function destroy($id)
{
    try {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json([
            'status' => true,
            'message' => 'Task deleted successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Task not found or already deleted'
        ], 404);
    }
}

    public function show($id){
        $task = auth()->user()->tasks()->findorFail($id);
        return response()->json($task);
    }
}
