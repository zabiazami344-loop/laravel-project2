<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class HomeController extends Controller
{
    public function index()
    {
        return view('Home', [
            'notes' => Note::all(),
        ]);
    }

    public function save(Request $request)
    {
        $request->validate([
            'note' => 'required|string|max:255',
        ]);

        Note::create([
            'note' => $request->input('note'),
        ]);

        return redirect()->route('home')
            ->with('success', 'Note saved successfully!');
    }

    public function edit(Note $note)
    {
        return view('Home', [
            'notes' => Note::all(),
            'data' => 'Home',
            'note' => $note,
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'note' => 'required|string|max:255',
        ]);

        $note->update($validated);

        return redirect()->route('home')
            ->with('success', 'Note updated successfully!');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()->route('home')
            ->with('success', 'Note deleted successfully!');
    }

}
