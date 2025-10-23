<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Carbon\Carbon;

class TodoController extends Controller
{
    // Menampilkan semua ToDo
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todo.index', compact('todos'));
    }

    // Menampilkan form untuk membuat ToDo baru
    public function create()
    {
        return view('todo.create');
    }

    // Menyimpan ToDo ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
        ]);

        $todo = new Todo();
        $todo->title = $request->title;
        $todo->description = $request->description;
        $todo->is_done = $request->has('is_done');
        if ($todo->is_done) {
            $todo->completed_at = Carbon::now();
        }
        $todo->save();

        return redirect('/')->with('success', 'ToDo berhasil ditambahkan!');
    }

    // Menandai ToDo sebagai selesai
    public function done($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->is_done = true;
        $todo->completed_at = Carbon::now();
        $todo->save();

        return redirect('/')->with('success', 'ToDo telah diselesaikan!');
    }

    // Menghapus ToDo
    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect('/')->with('success', 'ToDo berhasil dihapus!');
    }
}
