<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\TodoRequest;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index(){
        $todos = Todo::orderBy('created_at','asc')->get();
        return view('index')->with('todos', $todos);
    }

    public function show($id){
        $todo = Todo::find($id);
        return view('show')->with('todo', $todo);
    }

    public function create(){
        return view('create'); 
    }

    public function store(TodoRequest $request){

        $todo = new Todo();
        $todo->title = $request->input('title');
        $todo->content = $request->input('content');
        $todo->due = $request->input('due');
        $todo->save();

        return redirect('/')->with('success', 'Todo created successfully');
    }

    public function edit($id){
        $todo = Todo::find($id);
        
        return view('edit')->with('todo', $todo);
    }

    public function update(TodoRequest $request, $id){
        
        $todo = Todo::find($id);
        $todo->title = $request->input('title');
        $todo->content = $request->input('content');
        $todo->due = $request->input('due');
        $todo->save();

        return redirect('/')->with('success', 'Todo edited successfully');
    }

    public function delete($id){

        $todo = Todo::find($id);
        $todo->delete();

        return redirect('/')->with('success', 'Todo deleted successfully');
    }
}
