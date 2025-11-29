<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FielderSeasonStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'image', 'player_id', 'season_id', 'baseball_team_id', 'game', 'batting_average', 'ab', 'plate',
        'hit', 'single', 'double', 'triple', 'home_run', 'total_base', 'rbi', 'strikeout', 
        'strikeout_rate', 'sum_bb', 'bb', 'hb', 'ibb', 'sacrifice_hit', 'sacrifice_fly', 'double_play',
        'other_out', 'obp', 'slugging_average', 'ops', 'qualifying',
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

    public function gameFielderStats() {
        return $this->hasMany(GameFielderStat::class, 'player_id', 'player_id');
    }
}
