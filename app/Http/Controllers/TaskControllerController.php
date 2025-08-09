<?php

namespace App\Http\Controllers;

use App\Models\TaskController;
use Illuminate\Console\View\Components\Task;
use Illuminate\Http\Request;

class TaskControllerController extends Controller
{
    public function index(){
        $tasks = TaskController::all();
        return response()->json($tasks,200);
    }
    public function store(Request $request){
        $TaskValidate = $request->validate([
            'Title' => 'required',
            'Description' => 'required',

        ]);
        $task =TaskController::create([
            'Title' => $TaskValidate['Title'],
            'Description' => $TaskValidate['Description'],

        ]);
        return response()->json($task,201);
    }
    public function update(Request $request,$id){

        $task_id=TaskController::find($id);
        if(!$task_id){
            return response()->json(['message'=>'Task not found'],404);

        }else{
            $TaskValidate = $request->validate([

                'Title' => 'required',
                'Description' => 'required',
            ]);

            $task_id->update($TaskValidate);
            return response()->json($task_id,200);

        }
    }
    public function destroy($id){
        $task_id= TaskController::find($id);

        if(!$task_id){
            return response()->json(['message'=>'Task not found'],404);
        }
        $task_id->delete();
        return response()->json(['massage'=>'Task deleted successfully'],204);
    }
}
