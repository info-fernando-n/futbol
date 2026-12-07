<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with(['team', 'player', 'match.homeTeam', 'match.awayTeam'])->latest();

        if ($request->filled('category') && in_array($request->category, ['Jugador', 'Equipo', 'Partido'])) {
            $query->where('category', $request->category);
        }

        $photos = $query->get();

        return view('galleries.index', compact('photos'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();
        $players = Player::with('team')->orderBy('name')->get();
        $matches = GameMatch::with(['homeTeam', 'awayTeam'])->orderBy('round')->get();

        return view('galleries.create', compact('teams', 'players', 'matches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|in:Jugador,Equipo,Partido',
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:4096',
            'team_id' => 'nullable|exists:teams,id',
            'player_id' => 'nullable|exists:players,id',
            'game_match_id' => 'nullable|exists:matches,id',
        ]);

        $data['image_path'] = $request->file('image')->store('gallery', 'public');
        unset($data['image']);

        Gallery::create($data);

        return redirect()->route('galleries.index')->with('success', 'Fotografía subida a la galería.');
    }

    public function show(Gallery $gallery)
    {
        $gallery->load(['team', 'player', 'match.homeTeam', 'match.awayTeam']);

        return view('galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        return view('galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $gallery->update($request->validate(['title' => 'required|string|max:255']));

        return redirect()->route('galleries.index')->with('success', 'Título actualizado.');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        return redirect()->route('galleries.index')->with('success', 'Imagen eliminada.');
    }
}
