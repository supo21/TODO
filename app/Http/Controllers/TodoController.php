<?php

namespace App\Http\Controllers;

use App\Models\Todo; 
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // Show all todos
    public function index()
    {
        $todos = Todo::latest()->get();
        return view('todos.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    // Save a new todo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);
        Todo::create(['title' => $request->title]);
        return redirect()->route('todos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    // Toggle the completed status of a todo
    public function update(Request $request, Todo $todo)
    {
        $todo -> update(['completed' => !$todo->completed]);
        return redirect()->route('todos.index');
    }

    // Remove todo
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index');
    }
}
