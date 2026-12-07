<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
Use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::withCount('players')->orderBy('id')->get();
        return view('teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teams.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:teams,name',
            'city' => 'nullable|string|max:255',
            'coach' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'jersey_color' => 'nullable|string|max:100',
            'observations' => 'nullable|string',
            'team_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('team_photo')) {
            $data['team_photo'] = $request->file('team_photo')->store('teams', 'public');
        }

        Team::create($data);
        return redirect()->route('teams.index')->with('success', 'Equipo registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        $team->load('players');
        return view('teams.show', compact('team'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:teams,name,' . $team->id,
            'city' => 'nullable|string|max:255',
            'coach' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'jersey_color' => 'nullable|string|max:100',
            'observations' => 'nullable|string',
            'team_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('team_photo')) {
            if ($team->team_photo) Storage::disk('public')->delete($team->team_photo);
            $data['team_photo'] = $request->file('team_photo')->store('teams', 'public');
        }

        $team->update($data);
        return redirect()->route('teams.index')->with('success', 'Equipo actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        if ($team->team_photo) Storage::disk('public')->delete($team->team_photo);
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Equipo eliminado.');
    }
}
