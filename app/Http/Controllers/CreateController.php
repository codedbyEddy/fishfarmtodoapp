<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class CreateController extends Controller
{
    public function create(){
        $todos = Todo::orderBy('created_at', 'asc')->get();
        return view('create')->with('todos', $todos);
    }
    public function show($id){
        dd($id);
    }
}
