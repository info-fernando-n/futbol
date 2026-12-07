<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referee extends Model
{
    protected $fillable = ['main_referee', 'assistant_1', 'assistant_2', 'phone'];

    public function matches()
    {
        return $this->hasMany(GameMatch::class);
    }
}
