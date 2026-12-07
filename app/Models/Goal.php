<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $fillable = ['game_match_id', 'player_id', 'minute'];
    public function match() { return $this->belongsTo(GameMatch::class, 'game_match_id'); }
    public function player() { return $this->belongsTo(Player::class); }
}

