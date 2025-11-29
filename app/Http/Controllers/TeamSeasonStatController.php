<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeamSeasonStat;
use App\Models\League;
use App\Models\Season;

class TeamSeasonStatController extends Controller
{
    public function index(Request $request) {
        $misigan = League::where('name', 'ミシガンリーグ')->first(); 
        $seasons = $misigan->seasons()->orderBy('year', 'desc')->get();

        $select_season = $request->filled('season_id')
            ? $seasons->where('id', $request->season_id)->first()
            : $seasons->first();
            
        $team_season_stats = TeamSeasonStat::where('season_id', $select_season->id)
            ->with('baseballTeam')
            ->orderBy('rank', 'asc')
            ->get();

        return view('team_season_stats.index', compact('team_season_stats' ,'seasons', 'select_season'));
    }
}
