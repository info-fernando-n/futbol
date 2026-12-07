<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $teams = Team::with(['homeMatches', 'awayMatches'])->get();

        $standings = $teams->map(function ($team) {
            $pj = 0;
            $pg = 0;
            $pe = 0;
            $pp = 0;
            $gf = 0;
            $gc = 0;

            foreach ($team->homeMatches as $m) {
                if ($m->status === 'Jugado' && $m->home_goals !== null && $m->away_goals !== null) {
                    $pj++;
                    $gf += (int) $m->home_goals;
                    $gc += (int) $m->away_goals;
                    if ($m->home_goals > $m->away_goals) {
                        $pg++;
                    } elseif ($m->home_goals === $m->away_goals) {
                        $pe++;
                    } else {
                        $pp++;
                    }
                }
            }

            foreach ($team->awayMatches as $m) {
                if ($m->status === 'Jugado' && $m->home_goals !== null && $m->away_goals !== null) {
                    $pj++;
                    $gf += (int) $m->away_goals;
                    $gc += (int) $m->home_goals;
                    if ($m->away_goals > $m->home_goals) {
                        $pg++;
                    } elseif ($m->away_goals === $m->home_goals) {
                        $pe++;
                    } else {
                        $pp++;
                    }
                }
            }

            $pts = ($pg * 3) + $pe;
            $dg = $gf - $gc;

            return [
                'id' => $team->id,
                'name' => $team->name,
                'pj' => $pj,
                'pg' => $pg,
                'pe' => $pe,
                'pp' => $pp,
                'gf' => $gf,
                'gc' => $gc,
                'dg' => $dg,
                'pts' => $pts,
            ];
        })->sort(function ($a, $b) {
            if ($b['pts'] !== $a['pts']) {
                return $b['pts'] <=> $a['pts'];
            }
            if ($b['dg'] !== $a['dg']) {
                return $b['dg'] <=> $a['dg'];
            }
            if ($b['gf'] !== $a['gf']) {
                return $b['gf'] <=> $a['gf'];
            }
            return strcmp($a['name'], $b['name']);
        })->values();

        $topScorers = Player::with('team')
            ->withCount('goals')
            ->orderByDesc('goals_count')
            ->orderBy('name')
            ->get();

        return view('dashboard', compact('standings', 'topScorers'));
    }
}
