<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        return view('todo.index');
    }

    public function creat()
    {
        return view('todo.creat');
    }
    public function store(TodoRequest $request)
    {
       return $request->all();
    }
}
