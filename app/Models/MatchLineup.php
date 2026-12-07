<?php

// app/Models/MatchLineup.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchLineup extends Model
{
    protected $fillable = ['game_match_id', 'team_id', 'player_id', 'role_type'];
    public function match() { return $this->belongsTo(GameMatch::class, 'game_match_id'); }
    public function team() { return $this->belongsTo(Team::class); }
    public function player() { return $this->belongsTo(Player::class); }
}
