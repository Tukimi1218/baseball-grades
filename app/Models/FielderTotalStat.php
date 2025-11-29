<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FielderTotalStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'image', 'player_id', 'game', 'batting_average', 'ab', 'plate', 'hit', 
        'single', 'double', 'triple', 'home_run', 'rbi', 'total_base', 'strikeout',
        'strikeout_rate', 'sum_bb', 'bb', 'hb', 'ibb', 'sacrifice_hit', 'sacrifice_fly', 
        'double_play', 'other_out', 'obp', 'slugging_average', 'ops',
    ];

    public function player() {
        return $this->belongsTo(Player::class);
    }
}
