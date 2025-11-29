<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Season;
use App\Models\League;
use App\Models\Player;
use App\Models\BaseballTeam;
use App\Models\FielderSeasonStat;
use App\Models\PitcherSeasonStat;
use App\Models\TeamSeasonStat;

class SeasonController extends Controller
{
    public function index(Request $request) {
        $query = Season::with('league');

        // リーグ名検索
        if ($request->filled('search')) {
            $query->whereHas('league', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');                
            });
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'season_asc':
                    $query->orderBy('year', 'asc');
                    break;
                case 'league_asc':
                    $query->join('leagues', 'seasons.league_id', '=', 'leagues.id')
                        ->orderBy('leagues.name', 'asc');
                    break;
                case 'league_desc':
                    $query->join('leagues', 'seasons.league_id', '=', 'leagues.id')
                        ->orderBy('leagues.name', 'desc');
                    break;
            }
        } else {
            $query->orderByDesc('year')->get();
        }

        $seasons = $query->get();

        return view('seasons.index', compact('seasons'));
    }

    public function show($id) {
        $season = Season::findOrFail($id);

        return view('seasons.show', compact('season'));
    }

    public function create() {
        $leagues = League::all();

        return view('seasons.create', compact('leagues'));
    }

    public function store(Request $request) {
        $request->validate([
            'year' => 'required|integer|min:1|max:255',
            'league_id' => 'required|exists:leagues,id',
        ]);

        $season = Season::create([
            'year' => $request->year,
            'league_id' => $request->league_id,
        ]);

        $players = Player::all();
        $baseball_teams = BaseballTeam::all();
        if (!$players->isEmpty()) {
            foreach ($players as $player) {
                if ($player->baseballTeam->league_id == $season->league_id && $player->player_type == '野手') {
                    FielderSeasonStat::create([
                        'player_id' => $player->id,
                        'season_id' => $season->id,
                        'baseball_team_id' => $player->baseballTeam->id,
                        'game' => 0 , 
                        'batting_average' => 0, 
                        'ab' => 0, 'plate' => 0, 
                        'hit' => 0, 'single' => 0, 
                        'double' => 0, 
                        'triple' => 0, 
                        'home_run' => 0, 
                        'total_base' => 0, 
                        'rbi' => 0, 
                        'strikeout' => 0, 
                        'strikeout_rate' => 0, 
                        'sum_bb' => 0, 
                        'bb' => 0, 
                        'hb' => 0, 
                        'ibb' => 0, 
                        'sacrifice_hit' => 0,  
                        'sacrifice_fly' => 0, 
                        'double_play' => 0, 
                        'other_out' => 0, 
                        'obp' => 0, 
                        'slugging_average' => 0, 
                        'ops' => 0, 
                    ]);
                } elseif ($player->baseballTeam->league_id == $season->league_id && $player->player_type == '投手') {
                    PitcherSeasonStat::create([
                        'player_id' => $player->id,
                        'season_id' => $season->id,
                        'baseball_team_id' => $player->baseballTeam->id,
                        'pitching' => 0,
                        'defense_rate' => 0,
                        'out' => 0,
                        'damage' => 0,
                        'starter' => 0,
                        'cg' => 0,
                        'shutout' => 0,
                        'qs' => 0,
                        'hqs' => 0,
                        'win' => 0,
                        'lose' => 0,
                        'hold' => 0,
                        'save' => 0,
                        'win_rate' => 0,
                        'qs_rate' => 0,
                        'strikeout' => 0,
                        'strikeout_rate' => 0,
                        'sum_bb' => 0,
                        'bb' => 0,
                        'hb' => 0,
                        'wp' => 0,
                        'bork' => 0,
                        'batter' => 0,
                        'single' => 0,
                        'home_run' => 0,
                        'hit' => 0,
                        'hit_rate' => 0,
                        'k_bb' => 0,
                        'whip' => 0,
                    ]);
                }
            }
        }
        
        if (!$baseball_teams->isEmpty()) {
            foreach ($baseball_teams as $baseball_team) {
                if ($baseball_team->league_id == $season->league_id) {
                    TeamSeasonStat::create([
                        'season_id' => $season->id,
                        'baseball_team_id' => $baseball_team->id,
                        'game' => 0,
                        'win' => 0, 
                        'lose' => 0,
                        'bank' => 0, 
                        'rank' => 0, 
                        'win_rate' => 0, 
                        'lead' => 0,
                        'score' => 0, 
                        'damage' => 0, 
                        'ab' => 0, 
                        'out' => 0, 
                        'hit' => 0, 
                        'home_run' => 0, 
                        'total_base' => 0, 
                        'sum_bb' => 0, 
                        'bb' => 0, 
                        'hb' => 0, 
                        'ibb' => 0,
                        'sacrifice_hit' => 0,
                        'sacrifice_fly' => 0,
                        'obp' => 0,
                        'slugging_average' => 0,
                        'ops' => 0,
                        'batting_average' => 0, 
                        'defense_rate' => 0,
                    ]);
                }
            }
        }

        return redirect()->route('seasons.index')->with('success', 'シーズンを追加しました。');
    }

    public function edit($id) {
        $season = Season::findOrFail($id);
        $leagues = League::all();

        return view('seasons.edit', compact('season', 'leagues'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'year' => 'required|integer|min:1|max:255',
        ]);

        $season = Season::findOrFail($id);
        $season->year = $request->year;
        $season->save();

        return redirect()->route('seasons.show', $season->id)->with('success', 'シーズン情報を更新しました。');
    }

    public function destroy($id) {
        $season = Season::findOrFail($id);
        $season->delete();

        return redirect()->route('seasons.index')->with('success', 'シーズンを削除しました。');
    }
}
