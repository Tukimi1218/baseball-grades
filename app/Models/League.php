<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class League extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function baseballTeams() {
        return $this->hasMany(BaseballTeam::class);
    }

    public function seasons() {
        return $this->hasMany(Season::class);
    }
}
