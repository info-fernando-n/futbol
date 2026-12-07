<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Player;
use App\Models\GameMatch;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $scorers = Player::with('team')->withCount('goals')->orderByDesc('goals_count')->get();
        return view('goals.index', compact('scorers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matches = GameMatch::with(['homeTeam', 'awayTeam'])->get();
        $players = Player::with('team')->get();
        return view('goals.create', compact('matches', 'players'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'game_match_id' => 'required|exists:matches,id',
            'player_id' => 'required|exists:players,id',
            'minute' => 'nullable|integer|min:1|max:130',
        ]);

        Goal::create($data);
        return back()->with('success', 'Gol registrado en la tabla de goleadores.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Goal $goal)
    {
        return redirect()->route('goals.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Goal $goal)
    {
        return view('goals.edit', compact('goal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Goal $goal)
    {
        $goal->update($request->validate(['minute' => 'nullable|integer|min:1|max:130']));
        return redirect()->route('goals.index')->with('success', 'Gol actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Goal $goal)
    {
        $goal->delete();
        return back()->with('success', 'Gol eliminado.');
    }
}
