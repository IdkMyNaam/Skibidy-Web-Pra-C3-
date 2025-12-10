<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id',
        'match_id',
        'minute'
    ];

    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function match()
    {
        return $this->belongsTo(Game::class, 'match_id');
    }
}
