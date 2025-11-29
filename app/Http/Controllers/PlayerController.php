<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\League;
use App\Models\Player;
use App\Models\BaseballTeam;
use App\Models\Season;
use App\Models\FielderSeasonStat;
use App\Models\FielderTotalStat;
use App\Models\PitcherSeasonStat;
use App\Models\PitcherTotalStat;

class PlayerController extends Controller
{
    public function index(Request $request) {
        $baseball_teams = BaseballTeam::all();

        $query = Player::query();

        // 選手名検索
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('baseball_team_id')) {
            $query->where('baseball_team_id', $request->baseball_team_id);
        }



        $players = $query->get();

        return view('players.index', compact('baseball_teams', 'players'));
    }

    public function show($id) {
        $player = Player::findOrFail($id);
        $misigan = League::where('name', 'ミシガンリーグ')->first();
        $current_season = Season::where('league_id', $misigan->id)->orderByDesc('year')->first();
    
        if ($player->player_type == '野手') {
            $player_stats = $player->fielderSeasonStats;
            if ($current_season) {
                $current_stat = $player->fielderSeasonStats()->where('season_id', $current_season->id)->first();
                $season_stats = $player->fielderSeasonStats;
                $total_stat = $player->fielderTotalStat;
            } else {
                $current_stat = $player->fielderSeasonStats->first();
                $season_stats = $player->fielderSeasonStats;
                $total_stat = $player->fielderTotalStat;
            }
        } elseif ($player->player_type == '投手') {
            $player_stats = $player->pitcherSeasonStats;
            if ($current_season) {
                $current_stat = $player->pitcherSeasonStats()->where('season_id', $current_season->id)->first();
                $season_stats = $player->pitcherSeasonStats;
                $total_stat = $player->pitcherTotalStat;
            } else {
                $current_stat = $player->pitcherSeasonStats->first();
                $season_stats = $player->pitcherSeasonStats;
                $total_stat = $player->pitcherTotalStat;
            }
        }
        
        return view('players.show', compact('player', 'player_stats', 'current_stat', 'season_stats', 'total_stat'));
    }

    public function create(){
        $baseball_teams = BaseballTeam::all();

        return view('players.create', compact('baseball_teams'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:50',
            'number' => 'required|integer',
            'baseball_team_id' => 'required|exists:baseball_teams,id',
            'player_type' => 'required|in:野手,投手,二刀流',
            'age' => 'required|integer|min:16|max:60',
            'height' => 'required|integer|min:150|max:255',
            'weight' => 'required|integer|min:30|max:255',
            'position' => 'required|string',
            'year' => 'required|integer|min:1|max:50',
            'career' => 'required|string',
            'title' => 'nullable|string',
            'note' => 'nullable|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('players', 'public');
        } else {
            $image = null;
        }

        $player = Player::create([
            'name' => $request->name,
            'number' => $request->number,
            'baseball_team_id' => $request->baseball_team_id,
            'player_type' => $request->player_type,
            'age' => $request->age,
            'height' => $request->height,
            'weight' => $request->weight,
            'position' => $request->position,
            'year' => $request->year,
            'career' => $request->career,
            'title' => $request->title,
            'note' => $request->note,
            'image' => $image,
        ]);

        $season = Season::where('league_id', $player->baseballTeam->league_id)->orderByDesc('year')->first();
        if ($player->player_type == '野手') {
            FielderTotalStat::create([
                'player_id' => $player->id,
                'game' => 0,
                'batting_average' => 0,
                'ab' => 0,
                'plate' => 0,
                'hit' => 0,
                'single' => 0,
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

            if ($season) {
                FielderSeasonStat::create([
                    'player_id' => $player->id,
                    'season_id' => $season->id,
                    'baseball_team_id' => $player->baseballTeam->id,
                    'game' => 0,
                    'batting_average' => 0,
                    'ab' => 0,
                    'plate' => 0,
                    'hit' => 0,
                    'single' => 0,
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
            }
        } elseif ($player->player_type == '投手') {
            PitcherTotalStat::create([
                'player_id' => $player->id,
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

            if ($season) {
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

        return redirect()->route('players.index')->with('success', '選手を追加しました。');
    }

    public function edit($id) {
        $player = Player::findOrFail($id);
        $baseball_teams = BaseballTeam::all();

        return view('players.edit', compact('player', 'baseball_teams'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:50',
            'number' => 'required|integer',
            'baseball_team_id' => 'required|exists:baseball_teams,id',
            'player_type' => 'required|in:野手,投手,二刀流',
            'age' => 'required|integer|min:16|max:60',
            'height' => 'required|integer|min:150|max:255',
            'weight' => 'required|integer|min:30|max:255',
            'position' => 'required|string',
            'year' => 'required|integer|min:1|max:50',
            'career' => 'required|string',
            'title' => 'nullable|string',
            'note' => 'nullable|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        $player = Player::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($player->image) {
                Storage::disk('public')->delete($player->image);
            }
            $image = $request->file('image')->store('players', 'public');
            $player->image = $image;
        }

        $player->update([
            'name' => $request->name,
            'number' => $request->number,
            'baseball_team_id' => $request->baseball_team_id,
            'player_type' => $request->player_type,
            'age' => $request->age,
            'height' => $request->height,
            'weight' => $request->weight,
            'position' => $request->position,
            'year' => $request->year,
            'career' => $request->career,
            'title' => $request->title,
            'note' => $request->note,
        ]);

        return redirect()->route('players.show', $player->id)->with('success', '選手の情報を更新しました。');
    }

    public function fielder_qualifying(Request $request, $id) {
        $fielder = FielderSeasonStat::findOrFail($id);

        if ($request->qualifying) {
            $fielder->qualifying = false;
            $fielder->save();
        } else {
            $fielder->qualifying = true;
            $fielder->save();
        }
        
        return redirect()->route('players.show', $fielder->player->id)->with('success', '規定情報を更新しました。');
    }

    public function pitcher_qualifying(Request $request, $id) {
        $pitcher = PitcherSeasonStat::findOrFail($id);

        if ($request->qualifying) {
            $pitcher->qualifying = false;
            $pitcher->save();
        } else {
            $pitcher->qualifying = true;
            $pitcher->save();
        }
        
        return redirect()->route('players.show', $pitcher->player->id)->with('success', '規定情報を更新しました。');
    }

    public function player_retirement(Request $request, $id) {
        $player = Player::findOrFail($id);

        if ($request->retirement) {
            $player->retirement = false;
            $player->save();
        } else {
            $player->retirement = true;
            $player->save();
        }

        return redirect()->route('players.show', $player->id)->with('success', '引退情報を更新しました。');
    }
}
