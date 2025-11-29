<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'number', 'baseball_team_id', 'player_type', 'age', 'height', 'weight', 'position', 'year', 'career', 'title', 'note', 'image'];

    public function baseballTeam() {
        return $this->belongsTo(BaseballTeam::class);
    }

    public function fielderTotalStat() {
        return $this->hasOne(FielderTotalStat::class);
    }

    public function pitcherTotalStat() {
        return $this->hasOne(PitcherTotalStat::class);
    }

    public function gameFielderStats() {
        return $this->hasMany(GameFielderStat::class);
    }

    public function gamePitcherStats() {
        return $this->hasMany(GamePitcherStat::class);
    }

    public function fielderSeasonStats() {
        return $this->hasMany(FielderSeasonStat::class);
    }

    public function pitcherSeasonStats() {
        return $this->hasMany(PitcherSeasonStat::class);
    }
}
