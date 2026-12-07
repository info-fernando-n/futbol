<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'round', 'leg', 'match_date', 'match_time',
        'home_team_id', 'away_team_id', 'referee_id',
        'home_goals', 'away_goals', 'status'
    ];

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function referee()
    {
        return $this->belongsTo(Referee::class);
    }

    public function lineups()
    {
        return $this->hasMany(MatchLineup::class, 'game_match_id');
    }

    public function goals()
    {
        return $this->hasMany(Goal::class, 'game_match_id');
    }

    public function getScoreboardAttribute(): string
    {
        if ($this->status === 'Jugado' && !is_null($this->home_goals) && !is_null($this->away_goals)) {
            return "{$this->home_goals} - {$this->away_goals}";
        }
        return '— vs —';
    }
}
