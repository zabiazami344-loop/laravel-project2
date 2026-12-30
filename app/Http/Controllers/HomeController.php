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
}
