<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::with(['category', 'user'])->get();
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('notes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|string|exists:categories,category_id',
            'note_content' => 'required|string',
        ]);

        $note = Note::create([
            'category_id' => $request->category_id,
            'note_content' => $request->note_content,
            'user_id' => Auth::user()->user_id,
        ]);

        return redirect()->route('notes.index')->with('success', 'Note created successfully with ID: ' . $note->note_id);
    }

    public function show(Note $note)
    {
        $note->load(['category', 'user']);
        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        $categories = Category::all();
        $note->load(['category', 'user']);
        return view('notes.edit', compact('note', 'categories'));
    }

    public function update(Request $request, Note $note)
    {
        $request->validate([
            'category_id' => 'required|string|exists:categories,category_id',
            'note_content' => 'required|string',
        ]);

        $note->update([
            'category_id' => $request->category_id,
            'note_content' => $request->note_content,
            // user_id tetap sama, tidak diubah saat update
        ]);

        return redirect()->route('notes.index')->with('success', 'Note updated successfully.');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Note deleted successfully.');
    }
}