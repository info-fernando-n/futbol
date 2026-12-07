<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\Goal;
use App\Models\MatchLineup;
use App\Models\Referee;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GameMatchController extends Controller
{
    public function index()
    {
        $matches = GameMatch::with(['homeTeam', 'awayTeam', 'referee'])
            ->orderBy('round')
            ->orderBy('match_date')
            ->orderBy('match_time')
            ->get();

        return view('matches.index', compact('matches'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();
        $referees = Referee::orderBy('main_referee')->get();

        return view('matches.create', compact('teams', 'referees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'round' => 'required|integer|min:1',
            'leg' => 'required|in:ida,vuelta',
            'match_date' => 'nullable|date',
            'match_time' => 'nullable',
            'home_team_id' => 'required|exists:teams,id|different:away_team_id',
            'away_team_id' => 'required|exists:teams,id',
            'referee_id' => 'nullable|exists:referees,id',
            'home_goals' => 'nullable|integer|min:0',
            'away_goals' => 'nullable|integer|min:0',
            'status' => 'required|in:Pendiente,Jugado,Aplazado',
        ]);

        if ($data['status'] !== 'Jugado') {
            $data['home_goals'] = null;
            $data['away_goals'] = null;
        }

        GameMatch::create($data);

        return redirect()->route('matches.index')->with('success', 'Partido añadido al calendario.');
    }

    public function show(GameMatch $match)
    {
        $match->load([
            'homeTeam.players',
            'awayTeam.players',
            'referee',
            'lineups.player',
            'goals.player.team',
        ]);

        return view('matches.show', compact('match'));
    }

    public function edit(GameMatch $match)
    {
        $teams = Team::orderBy('name')->get();
        $referees = Referee::orderBy('main_referee')->get();

        return view('matches.edit', compact('match', 'teams', 'referees'));
    }

    public function update(Request $request, GameMatch $match)
    {
        $data = $request->validate([
            'round' => 'required|integer|min:1',
            'match_date' => 'nullable|date',
            'match_time' => 'nullable',
            'home_team_id' => 'required|exists:teams,id|different:away_team_id',
            'away_team_id' => 'required|exists:teams,id',
            'referee_id' => 'nullable|exists:referees,id',
            'home_goals' => 'nullable|integer|min:0',
            'away_goals' => 'nullable|integer|min:0',
            'status' => 'required|in:Pendiente,Jugado,Aplazado',
        ]);

        $data['referee_id'] = $request->filled('referee_id') ? (int) $request->input('referee_id') : null;

        if ($data['status'] !== 'Jugado') {
            $data['home_goals'] = null;
            $data['away_goals'] = null;
        }

        $match->update($data);

        return redirect()->route('matches.index')->with('success', 'Resultado y estado actualizados.');
    }

    public function destroy(GameMatch $match)
    {
        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Partido eliminado.');
    }

    // Generador automático de Fixture Todos contra Todos (Ida y Vuelta) para 8+ equipos
    public function generateFixture(Request $request)
    {
        $teams = Team::orderBy('id')->pluck('id')->toArray();
        $count = count($teams);

        if ($count < 8) {
            return redirect()->route('matches.index')
                ->with('error', "Hay {$count} equipos registrados; se requieren al menos 8 equipos para generar el fixture.");
        }

        DB::transaction(function () use ($teams) {
            Schema::disableForeignKeyConstraints();
            Goal::query()->delete();
            MatchLineup::query()->delete();
            GameMatch::query()->delete();
            Schema::enableForeignKeyConstraints();

            $list = $teams;
            $n = count($list);

            if ($n % 2 !== 0) {
                $list[] = null;
                $n++;
            }

            $rounds = $n - 1;
            $half = (int) ($n / 2);

            for ($round = 0; $round < $rounds; $round++) {
                for ($i = 0; $i < $half; $i++) {
                    $home = $list[$i];
                    $away = $list[$n - 1 - $i];

                    if (!is_null($home) && !is_null($away)) {
                        // Ida
                        GameMatch::create([
                            'round' => $round + 1,
                            'leg' => 'ida',
                            'home_team_id' => ($round % 2 === 0) ? $home : $away,
                            'away_team_id' => ($round % 2 === 0) ? $away : $home,
                            'status' => 'Pendiente',
                        ]);

                        // Vuelta
                        GameMatch::create([
                            'round' => $round + 1 + $rounds,
                            'leg' => 'vuelta',
                            'home_team_id' => ($round % 2 === 0) ? $away : $home,
                            'away_team_id' => ($round % 2 === 0) ? $home : $away,
                            'status' => 'Pendiente',
                        ]);
                    }
                }

                $pivot = array_shift($list);
                $last = array_pop($list);
                array_unshift($list, $last);
                array_unshift($list, $pivot);
            }
        });

        return redirect()->route('matches.index')
            ->with('success', 'Fixture todos contra todos (ida y vuelta) generado correctamente.');
    }

    // Guardar Alineación de Titulares y Reservas
    public function saveLineup(Request $request, GameMatch $match)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'titulares' => 'nullable|array',
            'reservas' => 'nullable|array',
        ]);

        $team = Team::findOrFail($request->team_id);

        MatchLineup::where('game_match_id', $match->id)
            ->where('team_id', $team->id)
            ->delete();

        $titularesIds = array_map('intval', $request->input('titulares', []));
        $reservasIds = array_values(array_diff(
            array_map('intval', $request->input('reservas', [])),
            $titularesIds
        ));

        foreach ($titularesIds as $playerId) {
            MatchLineup::create([
                'game_match_id' => $match->id,
                'team_id' => $team->id,
                'player_id' => $playerId,
                'role_type' => 'Titular',
            ]);
        }

        foreach ($reservasIds as $playerId) {
            MatchLineup::create([
                'game_match_id' => $match->id,
                'team_id' => $team->id,
                'player_id' => $playerId,
                'role_type' => 'Reserva',
            ]);
        }

        $titularesNames = \App\Models\Player::whereIn('id', $titularesIds)->pluck('name')->implode(', ');
        $reservasNames = \App\Models\Player::whereIn('id', $reservasIds)->pluck('name')->implode(', ');

        return back()->with(
            'lineup_success',
            "Alineación guardada para {$team->name} — Titulares: " . ($titularesNames ?: 'Ninguno') .
            " | Reservas: " . ($reservasNames ?: 'Ninguno')
        );
    }
}
