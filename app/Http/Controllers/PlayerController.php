<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $players = Player::with('team')->withCount('goals')->orderBy('team_id')->orderBy('number')->get();
        return view('players.index', compact('players'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teams = Team::orderBy('name')->get();
        return view('players.create', compact('teams'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'number' => 'required|integer|min:1|max:99',
            'position' => 'required|string|max:100',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('players', 'public');
        }

        Player::create($data);
        return redirect()->route('players.index')->with('success', 'Jugador registrado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Player $player)
    {
        $player->load(['team', 'goals.match']);
        return view('players.show', compact('player'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Player $player)
    {
        $teams = Team::orderBy('name')->get();
        return view('players.edit', compact('player', 'teams'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Player $player)
    {
        $data = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'number' => 'required|integer|min:1|max:99',
            'position' => 'required|string|max:100',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($player->photo) Storage::disk('public')->delete($player->photo);
            $data['photo'] = $request->file('photo')->store('players', 'public');
        }

        $player->update($data);
        return redirect()->route('players.index')->with('success', 'Jugador actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Player $player)
    {
        if ($player->photo) Storage::disk('public')->delete($player->photo);
        $player->delete();
        return redirect()->route('players.index')->with('success', 'Jugador eliminado.');
    }
}
