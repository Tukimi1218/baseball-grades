<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaseballTeam extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'league_id'];

    public function league() {
        return $this->belongsTo(League::class);
    }

    public function players() {
        return $this->hasMany(Player::class);
    }

    public function teamTotalStat() {
        return $this->hasOne(TeamTotalStat::class);
    }

    public function teamSeasonStats() {
        return $this->hasMany(TeamSeasonStat::class);
    }

    public function gameTeamStats() {
        return $this->hasMany(GameTeamStat::class);
    }

    public function homeGames() {
        return $this->hasMany(Game::class, 'home_team_id');
    }

    public function awayGames() {
        return $this->hasMany(Game::class, 'away_team_id');
    }

    public function fielderSeasonStats() {
        return $this->hasMany(FielderSeasonStat::class);
    }

    public function pitcherSeasonStats() {
        return $this->hasMany(PitcherSeasonStat::class);
    }

    public function gameFielderStats() {
        return $this->hasMany(GameFielderStat::class);
    }

    public function gamePitcherStats() {
        return $this->hasMany(GamePitcherStat::class);
    }
}
