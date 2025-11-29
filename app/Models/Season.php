<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Season extends Model
{
    use HasFactory;

    protected $fillable = ['year', 'league_id'];

    public function league() {
        return $this->belongsTo(League::class);
    }

    public function teamSeasonStats() {
        return $this->hasMany(TeamSeasonStat::class);
    }

    public function games() {
        return $this->hasMany(Game::class);
    }

    public function fielderSeasonStats() {
        return $this->hasMany(FielderSeasonStat::class);
    }

    public function pitcherSeasonStats() {
        return $this->hasMany(PitcherSeasonStat::class);
    }
}
