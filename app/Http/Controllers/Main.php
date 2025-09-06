<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class Main extends Controller
{
    public function home (){
        //$tasks = Task::all();
        //$tasks = Task::where('visible', 1)->get();
        $tasks = Task::orderBy('done')
        ->orderBy('created_at', 'desc')
        ->where('visible', 1)
        ->get();

        return view('home', ['tasks' => $tasks]);
    }

    public function list_invisibles (){

        $tasks = Task::orderBy('done')
        ->orderBy('created_at', 'desc')
        ->where('visible', 0)
        ->get();

        return view('home', ['tasks' => $tasks]);

    }

    public function new_task () {

        return view('new_task_form');

    }

    public function new_task_submit (Request $request) {

        $new_task = $request->input('task');

        $task = new Task;
        $task->task = $new_task;
        $task->save();

        return redirect()->route('home');

    } 

    public function task_done ($id_task) {

        $task = Task::find($id_task);
        $task->done = new \DateTime;
        $task->save();

        return redirect()->route('home');

    }

    public function task_undone ($id_task) {

        $task = Task::find($id_task);
        $task->done = null;
        $task->save();

        return redirect()->route('home');

    }

    public function edit_task ($id_task) {

        $task = Task::find($id_task);
        return view('edit_task_form', ['task' => $task]);

    }

    public function edit_task_submit (Request $request) {
        
        $id_task = $request->input('id');
        $edit_task = $request->input('edit_task');

        $task = Task::find($id_task);
        $task->task = $edit_task;
        $task->save();

        return redirect()->route('home');

    }

    public function task_invisible ($id_task) {

        $task = Task::find($id_task);
        $task->visible = 0;
        $task->save();

        return redirect()->route('home');

    }

    public function task_visible ($id_task) {

        $task = Task::find($id_task);
        $task->visible = 1;
        $task->save();

        return redirect()->route('home');

    }

    public function delete_task ($id_task) {

        $task = Task::find($id_task);
        $task->delete();

        return redirect()->route('home');

    }
}
?>
