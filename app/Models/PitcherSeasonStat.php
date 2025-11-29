<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PitcherSeasonStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'image', 'player_id', 'season_id', 'baseball_team_id', 'pitching', 'defense_rate', 'out', 'damage',
        'starter', 'cg', 'shutout', 'qs', 'hqs', 'win', 'lose', 'hold', 'save', 'win_rate',
        'qs_rate', 'strikeout', 'strikeout_rate', 'sum_bb', 'bb', 'hb', 'wp', 'bork', 'batter', 'single', 'home_run',
        'hit', 'hit_rate', 'k_bb', 'whip', 'qualifying',
    ];

    public function season() {
        return $this->belongsTo(Season::class);
    }

    public function player() {
        return $this->belongsTo(Player::class);
    }

    public function baseballTeam() {
        return $this->belongsTo(BaseballTeam::class);
    }

    public function gamePitcherStats() {
        return $this->hasMany(GamePitcherStat::class, 'player_id', 'player_id');
    }
}
