<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function gameTeamStats() {
        return $this->hasMany(GameTeamStat::class);
    }

    public function gameFielderStats() {
        return $this->hasMany(GameFielderStat::class);
    }

    public function gamePitcherStats() {
        return $this->hasMany(GamePitcherStat::class);
    }

    public function season() {
        return $this->belongsTo(Season::class);
    }

    public function homeTeam() {
        return $this->belongsTo(BaseballTeam::class, 'home_team_id');
    }

    public function awayTeam() {
        return $this->belongsTo(BaseballTeam::class, 'away_team_id');
    }
}
