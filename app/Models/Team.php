<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'points',
        'creator_id'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function homeGames()
    {
        return $this->hasMany(Game::class, 'team1_id');
    }

    public function awayGames()
    {
        return $this->hasMany(Game::class, 'team2_id');
    }
}
