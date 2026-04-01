<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function index()
    {
        $musics = Music::all();
        return view('musics.index', compact('musics'));
    }

    public function create()
    {
        return view('musics.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'genre' => 'nullable|string|max:255',
        ]);

        Music::create($request->only(['title', 'artist', 'genre']));

        return redirect()->route('musics.index')->with('success', 'Music created successfully');
    }

    public function show(Music $music)
    {
        return view('musics.show', compact('music'));
    }

    public function edit(Music $music)
    {
        return view('musics.edit', compact('music'));
    }

    public function update(Request $request, Music $music)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'genre' => 'nullable|string|max:255',
        ]);

        $music->update($request->only(['title', 'artist', 'genre']));

        return redirect()->route('musics.index')->with('success', 'Music updated successfully');
    }

    public function destroy(Music $music)
    {
        $music->delete();

        return redirect()->route('musics.index')->with('success', 'Music deleted successfully');
    }
}
