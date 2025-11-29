<?php

namespace App\Http\Controllers;

use App\Models\TeamTotalStat;
use Illuminate\Http\Request;
use App\Models\BaseballTeam;
use App\Models\League;
use App\Models\Season;
use App\Models\TeamSeasonStat;

class BaseballTeamController extends Controller
{
    public function index() {
        $baseball_teams = BaseballTeam::all();

        return view('baseball_teams.index', compact('baseball_teams'));
    }

    public function show($id) {
        $baseball_team = BaseballTeam::findOrFail($id);
        $players = $baseball_team->players;

        return view('baseball_teams.show', compact('baseball_team', 'players'));
    }

    public function create() {
        $leagues = League::all();

        return view('baseball_teams.create', compact('leagues'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:50',
            'league_id' => 'required|exists:leagues,id',
        ]);

        $baseball_team = BaseballTeam::create([
            'name' => $request->name,
            'league_id' => $request->league_id,
        ]);

        TeamTotalStat::create([
            'baseball_team_id' => $baseball_team->id,
            'game' => 0,
            'win' => 0,
            'lose' => 0,
            'bank' => 0,
            'win_rate' => 0,
            'lead' => 0,
            'score' => 0,
            'damage' => 0,
            'ab' => 0,
            'out' => 0,
            'hit' => 0,
            'home_run' => 0,
            'sum_bb' => 0,
            'bb' => 0,
            'hb' => 0,
            'ibb' => 0,
            'batting_average' => 0,
            'defense_rate' => 0,
        ]);

        $season = Season::where('league_id', $baseball_team->league_id)->orderByDesc('year')->first();

        if ($season) {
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
                'sum_bb' => 0,
                'bb' => 0,
                'hb' => 0,
                'ibb' => 0,
                'batting_average' => 0, 
                'defense_rate' => 0,
            ]);
        }
        
        return redirect()->route('baseball_teams.index')->with('success', 'チームを追加しました。');
    }

    public function edit($id) {
        $baseball_team = BaseballTeam::findOrFail($id);

        return view('baseball_teams.edit', compact('baseball_team'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $baseball_team = BaseballTeam::findOrFail($id);
        $baseball_team->name = $request->name;
        $baseball_team->save();

        return redirect()->route('baseball_teams.show', $baseball_team->id)->with('success', 'チーム情報を更新しました。');
    }

    public function destroy($id) {
        $baseball_team = BaseballTeam::findOrFail($id);

        $baseball_team->delete();

        return redirect()->route('baseball_teams.index')->with('success', 'チームを削除しました。');
    }
}
