<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamSeasonStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'season_id', 'baseball_team_id', 'game', 'win', 'lose', 'bank', 'rank', 
        'win_rate', 'lead', 'score', 'damage', 'ab', 'out', 'hit', 'home_run', 
        'total_base', 'sum_bb', 'bb', 'hb', 'ibb', 'sacrifice_hit', 'sacrifice_fly', 
        'obp', 'slugging_average', 'ops','batting_average', 'defense_rate'
    ];

    public function season() {
        return $this->belongsTo(Season::class);
    }

    public function baseballTeam() {
        return $this->belongsTo(BaseballTeam::class);
    }
}
