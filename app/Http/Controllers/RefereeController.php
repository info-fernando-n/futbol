<?php

namespace App\Http\Controllers;

use App\Models\Referee;
use Illuminate\Http\Request;

class RefereeController extends Controller
{
    public function index()
    {
        $referees = Referee::all();
        return view('referees.index', compact('referees'));
    }

    public function create()
    {
        return view('referees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'main_referee' => 'required|string|max:255',
            'assistant_1' => 'nullable|string|max:255',
            'assistant_2' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        Referee::create($data);
        return redirect()->route('referees.index')->with('success', 'Terna arbitral registrada.');
    }

    public function show(Referee $referee)
    {
        $referee->load('matches.homeTeam', 'matches.awayTeam');
        return view('referees.show', compact('referee'));
    }

    public function edit(Referee $referee)
    {
        return view('referees.edit', compact('referee'));
    }

    public function update(Request $request, Referee $referee)
    {
        $data = $request->validate([
            'main_referee' => 'required|string|max:255',
            'assistant_1' => 'nullable|string|max:255',
            'assistant_2' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $referee->update($data);
        return redirect()->route('referees.index')->with('success', 'Terna arbitral actualizada.');
    }

    public function destroy(Referee $referee)
    {
        $referee->delete();
        return redirect()->route('referees.index')->with('success', 'Terna arbitral eliminada.');
    }
}
