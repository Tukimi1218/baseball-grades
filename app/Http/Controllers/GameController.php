<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Game;
use App\Models\BaseballTeam;
use App\Models\Season;
use App\Models\GameTeamStat;
use App\Models\TeamSeasonStat;
use App\Models\TeamTotalStat;
use App\Models\Player;
use App\Models\GameFielderStat;
use App\Models\GamePitcherStat;
use App\Models\FielderSeasonStat;
use App\Models\PitcherSeasonStat;
use App\Models\FielderTotalStat;
use App\Models\PitcherTotalStat;

class GameController extends Controller
{
    public function index(Request $request) {
        $query = Game::query();
        $baseball_teams = BaseballTeam::all();
        $seasons = Season::all();

        if ($request->filled('baseball_team_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('home_team_id', $request->baseball_team_id)
                ->orWhere('away_team_id', $request->baseball_team_id);
            });
        }

        if ($request->filled('season_id')) {
            $query->where('season_id', $request->season_id);
        }

        if ($request->filled('game')) {
            $query->where('game', 'like', $request->game);
        }

        if ($request->filled('player_name')) {
            $player_name = $request->player_name;

            // 名前から該当する選手を検索
            $player_ids = Player::where('name', 'like', "%{$player_name}%")->pluck('id');

            // その選手が出場した試合IDを取得
            $game_ids_fielder = GameFielderStat::whereIn('player_id', $player_ids)->pluck('game_id');
            $game_ids_pitcher = GamePitcherStat::whereIn('player_id', $player_ids)->pluck('game_id');

            $all_game_ids = $game_ids_fielder->merge($game_ids_pitcher)->unique();

            if (!empty($all_game_ids)) {
                $query->whereIn('id', $all_game_ids);
            } else {
                $query->whereRaw('0 = 1');
            }
        }
           
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'date_asc' :
                    $query->orderBy('date', 'asc');
                    break;
                case 'date_desc' :
                    $query->orderBy('date', 'desc');
                    break;
                case 'game_asc' :
                    $query->orderBy('game', 'asc');
                    break;
                case 'game_desc' :
                    $query->orderBy('game', 'desc');
                    break;
            }
        } else {
            $query->orderByDesc('date');
        }

        $games = $query->with(['homeTeam', 'awayTeam', 'season'])->paginate(10);

        // 検索条件があればappends()を追加
        if ($request->query()) {
            $games->appends($request->query());
        }

        return view('games.index', compact('games', 'baseball_teams', 'seasons'));
    }

    public function create() {
        $teams = BaseballTeam::all();
        $seasons = Season::all();

        return view('games.create', compact('teams', 'seasons'));
    }

    public function store(Request $request) {
        $request->validate([
            'season_id' => 'required|exists:seasons,id',
            'date' => 'required|date',
            'game' => 'required|integer',
            'url' => 'nullable|string',
            'home_team_id' => 'required|exists:baseball_teams,id',
            'away_team_id' => 'required|exists:baseball_teams,id',
            'venue' => 'required|string|max:50',
        ]);

        $game = Game::create([
            'season_id' => $request->season_id,
            'date' => $request->date,
            'game' => $request->game,
            'url' => $request->url,
            'home_team_id' => $request->home_team_id,
            'away_team_id' => $request->away_team_id,
            'venue' => $request->venue,
            'home_score' => 0,
            'away_score' => 0,
            'is_finished' => false,
        ]);

        GameTeamStat::create([
            'game_id' => $game->id,
            'baseball_team_id' => $game->home_team_id,
            'score' => 0,
            'damage' => 0,
            'is_win' => false,
            'ab' => 0,
            'out' => 0,
            'hit' => 0,
            'home_run' => 0,
            'total_base' => 0,
            'sum_bb' => 0,
            'bb' => 0,
            'hb' => 0,
            'ibb' => 0,
            'obp' => 0,
            'slugging_average' => 0,
            'ops' => 0,
            'batting_average' => 0,
            'defense_rate' => 0,
        ]);

        GameTeamStat::create([
            'game_id' => $game->id,
            'baseball_team_id' => $game->away_team_id,
            'score' => 0,
            'damage' => 0,
            'is_win' => false,
            'ab' => 0,
            'out' => 0,
            'hit' => 0,
            'home_run' => 0,
            'total_base' => 0,
            'sum_bb' => 0,
            'bb' => 0,
            'hb' => 0,
            'ibb' => 0,
            'obp' => 0,
            'slugging_average' => 0,
            'ops' => 0,
            'batting_average' => 0,
            'defense_rate' => 0,
        ]);

        return redirect()->route('games.index')->with('success', '試合を作成しました。');
    }

    public function show($id) {
        $game = Game::with(['homeTeam', 'awayTeam', 'gameFielderStats.player', 'gamePitcherStats.player'])->findOrFail($id);
        $away_team_fielder_stats = $game->gameFielderStats()->where('baseball_team_id', $game->away_team_id)->orderBy('batting_order', 'asc')->get();
        $home_team_fielder_stats = $game->gameFielderStats()->where('baseball_team_id', $game->home_team_id)->orderBy('batting_order', 'asc')->get();
        $away_team_pitcher_stats = $game->gamePitcherStats()->where('baseball_team_id', $game->away_team_id)->orderBy('appearance_order', 'asc')->get();
        $home_team_pitcher_stats = $game->gamePitcherStats()->where('baseball_team_id', $game->home_team_id)->orderBy('appearance_order', 'asc')->get();

        return view('games.show', compact('game', 'away_team_fielder_stats', 'home_team_fielder_stats', 'away_team_pitcher_stats', 'home_team_pitcher_stats'));
    }

    public function edit(Game $game) {
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game) {
        $request->validate([
            'season_id' => 'required|exists:seasons,id',
            'date' => 'required|date',
            'game' => 'required|integer',
            'url' => 'nullable|string',
            'home_team_id' => 'required|exists:baseball_teams,id',
            'away_team_id' => 'required|exists:baseball_teams,id',
            'venue' => 'required|string|max:50',
        ]);

        $game->update($request->all());

        return redirect()->route('games.show', $game->id)->with('success', '試合情報を更新しました。');
    }

    public function destroy(Game $game) {
        DB::beginTransaction();
        $gameFielderStats = GameFielderStat::where('game_id', $game->id)->get();
        $gamePitcherStats = GamePitcherStat::where('game_id', $game->id)->get();

        if (!$gameFielderStats->isEmpty()) {
            try {
                foreach ($gameFielderStats as $stat) {
                    $seasonStat = FielderSeasonStat::where([
                        'player_id' => $stat->player_id,
                        'season_id' => $game->season->id,
                        'baseball_team_id' => $stat->baseball_team_id,
                    ])->first();
        
                    $totalStat = FielderTotalStat::where('player_id', $stat->player_id)->first();
                    $total_base = $stat->single * 1 + $stat->double * 2 + $stat->triple * 3 + $stat->home_run * 4;
                            
                    if ($seasonStat) {
                        $seasonStat->decrement('game');
                        $seasonStat->decrement('ab', $stat->ab);
                        $seasonStat->decrement('plate', $stat->plate);
                        $seasonStat->decrement('hit', $stat->hit);
                        $seasonStat->decrement('single', $stat->single);
                        $seasonStat->decrement('double', $stat->double);
                        $seasonStat->decrement('triple', $stat->triple);
                        $seasonStat->decrement('home_run', $stat->home_run);
                        $seasonStat->decrement('total_base', $total_base);
                        $seasonStat->decrement('rbi', $stat->rbi);
                        $seasonStat->decrement('strikeout', $stat->strikeout);
                        $seasonStat->decrement('sum_bb', $stat->sum_bb);
                        $seasonStat->decrement('bb', $stat->bb);
                        $seasonStat->decrement('hb', $stat->hb);
                        $seasonStat->decrement('ibb', $stat->ibb);
                        $seasonStat->decrement('sacrifice_hit', $stat->sacrifice_hit);
                        $seasonStat->decrement('sacrifice_fly', $stat->sacrifice_fly);
                        $seasonStat->decrement('double_play', $stat->double_play);
                        $seasonStat->decrement('other_out', $stat->other_out);
        
                        // シーズン成績の再計算
                        $seasonStat->batting_average = $seasonStat->ab > 0 ? $seasonStat->hit / $seasonStat->ab : 0;
                        $seasonStat->strikeout_rate = $seasonStat->plate > 0 ? $seasonStat->strikeout / $seasonStat->plate : 0;
                        $seasonStat->obp = ($seasonStat->ab + $seasonStat->sum_bb + $seasonStat->sacrifice_fly) > 0 ? 
                            ($seasonStat->hit + $seasonStat->sum_bb) / ($seasonStat->ab + $seasonStat->sum_bb + $seasonStat->sacrifice_fly) : 0;
                        $seasonStat->slugging_average = $seasonStat->ab > 0 ? $seasonStat->total_base / $seasonStat->ab : 0;
                        $seasonStat->ops = $seasonStat->obp + $seasonStat->slugging_average;
        
                        $seasonStat->save();
                    }
        
                    if ($totalStat) {
                        $totalStat->decrement('game');
                        $totalStat->decrement('ab', $stat->ab);
                        $totalStat->decrement('plate', $stat->plate);
                        $totalStat->decrement('hit', $stat->hit);
                        $totalStat->decrement('single', $stat->single);
                        $totalStat->decrement('double', $stat->double);
                        $totalStat->decrement('triple', $stat->triple);
                        $totalStat->decrement('home_run', $stat->home_run);
                        $totalStat->decrement('total_base', $total_base);
                        $totalStat->decrement('rbi', $stat->rbi);
                        $totalStat->decrement('strikeout', $stat->strikeout);
                        $totalStat->decrement('sum_bb', $stat->sum_bb);
                        $totalStat->decrement('bb', $stat->bb);
                        $totalStat->decrement('hb', $stat->hb);
                        $totalStat->decrement('ibb', $stat->ibb);
                        $totalStat->decrement('sacrifice_hit', $stat->sacrifice_hit);
                        $totalStat->decrement('sacrifice_fly', $stat->sacrifice_fly);
                        $totalStat->decrement('double_play', $stat->double_play);
                        $totalStat->decrement('other_out', $stat->other_out);
        
                        // 通算成績の再計算
                        $totalStat->batting_average = $totalStat->ab > 0 ? $totalStat->hit / $totalStat->ab : 0;
                        $totalStat->strikeout_rate = $totalStat->plate > 0 ? $totalStat->strikeout / $totalStat->plate : 0;
                        $totalStat->obp = ($totalStat->ab + $totalStat->sum_bb + $totalStat->sacrifice_fly) > 0 ? 
                            ($totalStat->hit + $totalStat->sum_bb) / ($totalStat->ab + $totalStat->sum_bb + $totalStat->sacrifice_fly) : 0;
                        $totalStat->slugging_average = $totalStat->ab > 0 ? $totalStat->total_base / $totalStat->ab : 0;
                        $totalStat->ops = $totalStat->obp + $totalStat->slugging_average;
        
                        $totalStat->save();
                    }
        
                    DB::commit();
                    // 試合の野手成績を削除
                    $stat->delete(); 
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->route('games.index')->with('error', 'エラーが発生しました。' . $e->getMessage());
            }
        } elseif (!$gamePitcherStats->isEmpty()) {
            try {
                foreach ($gamePitcherStats as $pitcher_stat) {
                    $season_stat = PitcherSeasonStat::where([
                        'player_id' => $pitcher_stat->player_id,
                        'season_id' => $game->season->id,
                        'baseball_team_id' => $pitcher_stat->baseball_team_id,
                    ])->first();

                    $total_stat = PitcherTotalStat::where('player_id', $pitcher_stat->player_id)->first();

                    if ($season_stat) {
                        $season_stat->decrement('pitching');
                        $season_stat->decrement('out', $pitcher_stat->out);
                        $season_stat->decrement('damage', $pitcher_stat->damage);
                        $season_stat->when($pitcher_stat->starter, fn($q) => $q->decrement('starter')); 
                        $season_stat->when($pitcher_stat->cg, fn($q) => $q->decrement('cg'));
                        $season_stat->when($pitcher_stat->shutout, fn($q) => $q->decrement('shutout'));
                        $season_stat->when($pitcher_stat->qs, fn($q) => $q->decrement('qs'));
                        $season_stat->when($pitcher_stat->hqs, fn($q) => $q->decrement('hqs'));
                        $season_stat->when($pitcher_stat->win, fn($q) => $q->decrement('win'));
                        $season_stat->when($pitcher_stat->lose, fn($q) => $q->decrement('lose'));
                        $season_stat->when($pitcher_stat->hold, fn($q) => $q->decrement('hold'));
                        $season_stat->when($pitcher_stat->save, fn($q) => $q->decrement('save'));
                        $season_stat->decrement('strikeout', $pitcher_stat->strikeout);
                        $season_stat->decrement('sum_bb', $pitcher_stat->sum_bb);
                        $season_stat->decrement('bb', $pitcher_stat->bb);
                        $season_stat->decrement('hb', $pitcher_stat->hb);
                        $season_stat->decrement('hb', $pitcher_stat);
                        $season_stat->decrement('wp', $pitcher_stat->wp);
                        $season_stat->decrement('bork', $pitcher_stat->bork);
                        $season_stat->decrement('batter', $pitcher_stat->batter);
                        $season_stat->decrement('single', $pitcher_stat->single);
                        $season_stat->decrement('home_run', $pitcher_stat->home_run);
                        $season_stat->decrement('hit', $pitcher_stat->hit);

                        $season_stat->defense_rate = ($season_stat->out > 0) ? ($season_stat->damage * 27) / $season_stat->out : 999.99;
                        $season_stat->win_rate = ($season_stat->win + $season_stat->lose > 0) ? $season_stat->win / ($season_stat->win + $season_stat->lose) : 0;
                        $season_stat->qs_rate = ($season_stat->starter > 0) ? ($season_stat->qs + $season_stat->hqs) / $season_stat->starter : 0;
                        $season_stat->strikeout_rate = ($season_stat->out > 0) ? ($season_stat->strikeout * 27) / $season_stat->out : 27.000;
                        $season_stat->hit_rate = ($season_stat->batter - $season_stat->sum_bb > 0) ? $season_stat->hit / ($season_stat->batter - $season_stat->sum_bb) : 0;
                        $season_stat->k_bb = ($season_stat->bb > 0) ? $season_stat->strikeout / $season_stat->bb : 999.99;
                        $season_stat->whip = (floor($season_stat->out / 3) + ($season_stat->out % 3) * 0.33 > 0) ? ($season_stat->bb + $season_stat->hit) / (floor($season_stat->out / 3) + ($season_stat->out % 3) * 0.33 > 0) : 0; 
                        $season_stat->save();
                    }

                    if ($total_stat) {
                        $total_stat->decrement('pitching');
                        $total_stat->decrement('out', $pitcher_stat->out);
                        $total_stat->decrement('damage', $pitcher_stat->damage);
                        $total_stat->when($pitcher_stat->starter, fn($q) => $q->decrement('starter')); 
                        $total_stat->when($pitcher_stat->cg, fn($q) => $q->decrement('cg'));
                        $total_stat->when($pitcher_stat->shutout, fn($q) => $q->decrement('shutout'));
                        $total_stat->when($pitcher_stat->qs, fn($q) => $q->decrement('qs'));
                        $total_stat->when($pitcher_stat->hqs, fn($q) => $q->decrement('hqs'));
                        $total_stat->when($pitcher_stat->win, fn($q) => $q->decrement('win'));
                        $total_stat->when($pitcher_stat->lose, fn($q) => $q->decrement('lose'));
                        $total_stat->when($pitcher_stat->hold, fn($q) => $q->decrement('hold'));
                        $total_stat->when($pitcher_stat->save, fn($q) => $q->decrement('save'));
                        $total_stat->decrement('strikeout', $pitcher_stat->strikeout);
                        $total_stat->decrement('sum_bb', $pitcher_stat->sum_bb);
                        $total_stat->decrement('bb', $pitcher_stat->bb);
                        $total_stat->decrement('hb', $pitcher_stat->hb);
                        $total_stat->decrement('hb', $pitcher_stat);
                        $total_stat->decrement('wp', $pitcher_stat->wp);
                        $total_stat->decrement('bork', $pitcher_stat->bork);
                        $total_stat->decrement('batter', $pitcher_stat->batter);
                        $total_stat->decrement('single', $pitcher_stat->single);
                        $total_stat->decrement('home_run', $pitcher_stat->home_run);
                        $total_stat->decrement('hit', $pitcher_stat->hit);

                        $total_stat->defense_rate = ($total_stat->out > 0) ? ($total_stat->damage * 27) / $total_stat->out : 999.99;
                        $total_stat->win_rate = ($total_stat->win + $total_stat->lose > 0) ? $total_stat->win / ($total_stat->win + $total_stat->lose) : 0;
                        $total_stat->qs_rate = ($total_stat->starter > 0) ? ($total_stat->qs + $total_stat->hqs) / $total_stat->starter : 0;
                        $total_stat->strikeout_rate = ($total_stat->out > 0) ? ($total_stat->strikeout * 27) / $total_stat->out : 27.000;
                        $total_stat->hit_rate = ($total_stat->batter - $total_stat->sum_bb > 0) ? $total_stat->hit / ($total_stat->batter - $total_stat->sum_bb) : 0;
                        $total_stat->k_bb = ($total_stat->bb > 0) ? $total_stat->strikeout / $total_stat->bb : 999.99;
                        $total_stat->whip = (floor($total_stat->out / 3) + ($total_stat->out % 3) * 0.33 > 0) ? ($total_stat->bb + $total_stat->hit) / (floor(num: $total_stat->out / 3) + ($total_stat->out % 3) * 0.33 > 0) : 0; 
                        $total_stat->save();
                    }
                    DB::commit();
                    // 試合の野手成績を削除
                    $pitcher_stat->delete(); 
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->route('games.index')->with('error', 'エラーが発生しました。' . $e->getMessage());
            }
        }
        $game->delete();
        DB::commit();

        return redirect()->route('games.index')->with('success', '試合を削除しました。');
    }

    public function game_finish(Game $game) {
        if ($game->is_finished) {
            return;
        }

        $home_fielders = $game->gameFielderStats->where('baseball_team_id', $game->home_team_id);
        $home_pitchers = $game->gamePitcherStats->where('baseball_team_id', $game->home_team_id);
        $away_fielders = $game->gameFielderStats->where('baseball_team_id', $game->away_team_id);
        $away_pitchers = $game->gamePitcherStats->where('baseball_team_id', $game->away_team_id);

        $home_team_stat = GameTeamStat::firstOrNew([
            'game_id' => $game->id,
            'baseball_team_id' => $game->home_team_id
        ]);
        $away_team_stat = GameTeamStat::firstOrNew([
            'game_id' => $game->id,
            'baseball_team_id' => $game->away_team_id
        ]);

        $home_team_stat->score = $away_pitchers->sum('damage');
        $home_team_stat->damage = $home_pitchers->sum('damage');
        $home_team_stat->ab = $home_fielders->sum('ab');
        $home_team_stat->out = $home_pitchers->sum('out');
        $home_team_stat->hit = $home_fielders->sum('hit');
        $home_team_stat->home_run = $home_fielders->sum('home_run');
        $home_team_stat->total_base = $home_fielders->sum('total_base');
        $home_team_stat->sum_bb = $home_fielders->sum('sum_bb');
        $home_team_stat->bb = $home_fielders->sum('bb');
        $home_team_stat->hb = $home_fielders->sum('hb');
        $home_team_stat->ibb = $home_fielders->sum('ibb');
        $home_team_stat->sacrifice_hit = $home_fielders->sum('sacrifice_hit');
        $home_team_stat->sacrifice_fly = $home_fielders->sum('sacrifice_fly');

        $home_team_stat->batting_average = ($home_team_stat->ab > 0) ? round($home_team_stat->hit / $home_team_stat->ab, 3) : null;
        $home_team_stat->defense_rate = ($home_pitchers->sum('out') > 0) ? round($home_pitchers->sum('damage') * 27 / $home_pitchers->sum('out'), 2) : null;
        $home_team_obp = ($home_team_stat->ab + $home_team_stat->sum_bb + $home_team_stat->sacrifice_fly) > 0 ? ($home_team_stat->hit + $home_team_stat->sum_bb) / ($home_team_stat->ab + $home_team_stat->sum_bb + $home_team_stat->sacrifice_fly) : 0;
        $home_team_slugging_average = $home_team_stat->ab > 0 ? $home_team_stat->total_base / $home_team_stat->ab : 0;
        $home_team_ops = $home_team_obp + $home_team_slugging_average;
        $home_team_stat->obp = $home_team_obp;
        $home_team_stat->slugging_average = $home_team_slugging_average;
        $home_team_stat->ops = $home_team_ops;

        $away_team_stat->score = $home_pitchers->sum('damage');
        $away_team_stat->damage = $away_pitchers->sum('damage');
        $away_team_stat->ab = $away_fielders->sum('ab');
        $away_team_stat->out = $away_pitchers->sum('out');
        $away_team_stat->hit = $away_fielders->sum('hit');
        $away_team_stat->home_run = $away_fielders->sum('home_run');
        $away_team_stat->total_base = $away_fielders->sum('total_base');
        $away_team_stat->sum_bb = $away_fielders->sum('sum_bb');
        $away_team_stat->bb = $away_fielders->sum('bb');
        $away_team_stat->hb = $away_fielders->sum('hb');
        $away_team_stat->ibb = $away_fielders->sum('ibb');
        $away_team_stat->sacrifice_hit = $away_fielders->sum('sacrifice_hit');
        $away_team_stat->sacrifice_fly = $away_fielders->sum('sacrifice_fly');

        $away_team_stat->batting_average = ($away_team_stat->ab > 0) ? round($away_team_stat->hit / $away_team_stat->ab, 3) : null;
        $away_team_stat->defense_rate = ($away_pitchers->sum('out') > 0) ? round($away_pitchers->sum('damage') * 27 / $away_pitchers->sum('out'), 2) : null;
        $away_team_obp = ($away_team_stat->ab + $away_team_stat->sum_bb + $away_team_stat->sacrifice_fly) > 0 ? ($away_team_stat->hit + $away_team_stat->sum_bb) / ($away_team_stat->ab + $away_team_stat->sum_bb + $away_team_stat->sacrifice_fly) : 0;
        $away_team_slugging_average = $away_team_stat->ab > 0 ? $away_team_stat->total_base / $away_team_stat->ab : 0;
        $away_team_ops = $away_team_obp + $away_team_slugging_average;
        $away_team_stat->obp = $away_team_obp;
        $away_team_stat->slugging_average = $away_team_slugging_average;
        $away_team_stat->ops = $away_team_ops;

        $home_team_stat->is_win = $home_team_stat->score > $away_team_stat->score;
        $away_team_stat->is_win = $away_team_stat->score > $home_team_stat->score;

        $home_team_stat->save();
        $away_team_stat->save();

        $game->is_finished = true;
        $game->home_score = $home_team_stat->score;
        $game->away_score = $away_team_stat->score;
        $game->save();

        $home_team_season_stat = TeamSeasonStat::firstOrNew([
            'season_id' => $game->season->id,
            'baseball_team_id' => $game->home_team_id,
        ]);
        $away_team_season_stat = TeamSeasonStat::firstOrNew([
            'season_id' => $game->season->id,
            'baseball_team_id' => $game->away_team_id,
        ]);

        $home_team_season_stat->game += 1;
        $home_team_season_stat->win += $home_team_stat->is_win ? 1 : 0;
        $home_team_season_stat->lose += $home_team_stat->is_win ? 0 : 1;
        $home_team_season_stat->score += $home_team_stat->score;
        $home_team_season_stat->damage += $home_team_stat->damage;
        $home_team_season_stat->ab += $home_team_stat->ab;
        $home_team_season_stat->out += $home_team_stat->out;
        $home_team_season_stat->hit += $home_team_stat->hit;
        $home_team_season_stat->home_run += $home_team_stat->home_run;
        $home_team_season_stat->total_base += $home_team_stat->total_base;
        $home_team_season_stat->sum_bb += $home_team_stat->sum_bb;
        $home_team_season_stat->bb += $home_team_stat->bb;
        $home_team_season_stat->hb += $home_team_stat->hb;
        $home_team_season_stat->ibb += $home_team_stat->ibb;
        $home_team_season_stat->sacrifice_hit += $home_team_stat->sacrifice_hit;
        $home_team_season_stat->sacrifice_fly += $home_team_stat->sacrifice_fly;
        $home_team_season_stat->win_rate = ($home_team_season_stat->game > 0) ? round($home_team_season_stat->win / $home_team_season_stat->game, 3) : 1;
        $home_team_season_stat->batting_average = ($home_team_season_stat->ab > 0) ? round($home_team_season_stat->hit / $home_team_season_stat->ab, 3) : 1;
        $home_team_season_stat->defense_rate = ($home_team_season_stat->out > 0) ? round($home_team_season_stat->damage * 27 / $home_team_season_stat->out, 2) : 1;

        // obp,slugging_average,opsの計算式と代入
        $home_team_season_obp = ($home_team_season_stat->ab + $home_team_season_stat->sum_bb + $home_team_season_stat->sacrifice_fly) > 0 ? ($home_team_season_stat->hit + $home_team_season_stat->sum_bb) / ($home_team_season_stat->ab + $home_team_season_stat->sum_bb + $home_team_season_stat->sacrifice_fly) : 0;
        $home_team_season_slugging_average = $home_team_season_stat->ab > 0 ? $home_team_season_stat->total_base / $home_team_season_stat->ab : 0;
        $home_team_season_ops = $home_team_season_obp + $home_team_season_slugging_average;
        $home_team_season_stat->obp = $home_team_season_obp;
        $home_team_season_stat->slugging_average = $home_team_season_slugging_average;
        $home_team_season_stat->ops = $home_team_season_ops;

        $home_team_season_stat->save();

        $away_team_season_stat->game += 1;
        $away_team_season_stat->win += $away_team_stat->is_win ? 1 : 0;
        $away_team_season_stat->lose += $away_team_stat->is_win ? 0 : 1;
        $away_team_season_stat->score += $away_team_stat->score;
        $away_team_season_stat->damage += $away_team_stat->damage;
        $away_team_season_stat->ab += $away_team_stat->ab;
        $away_team_season_stat->out += $away_team_stat->out;
        $away_team_season_stat->hit += $away_team_stat->hit;
        $away_team_season_stat->home_run += $away_team_stat->home_run;
        $away_team_season_stat->total_base += $away_team_stat->total_base;
        $away_team_season_stat->sum_bb += $away_team_stat->sum_bb;
        $away_team_season_stat->bb += $away_team_stat->bb;
        $away_team_season_stat->hb += $away_team_stat->hb;
        $away_team_season_stat->ibb += $away_team_stat->ibb;
        $away_team_season_stat->sacrifice_hit += $away_team_stat->sacrifice_hit;
        $away_team_season_stat->sacrifice_fly += $away_team_stat->sacrifice_fly;
        $away_team_season_stat->win_rate = ($away_team_season_stat->game > 0) ? round($away_team_season_stat->win / $away_team_season_stat->game, 3) : 1;
        $away_team_season_stat->batting_average = ($away_team_season_stat->ab > 0) ? round($away_team_season_stat->hit / $away_team_season_stat->ab, 3) : 1;
        $away_team_season_stat->defense_rate = ($away_team_season_stat->out > 0) ? round($away_team_season_stat->damage * 27 / $away_team_season_stat->out, 2) : 1;

        // obp,slugging_average,opsの計算式と代入
        $away_team_season_obp = ($away_team_season_stat->ab + $away_team_season_stat->sum_bb + $away_team_season_stat->sacrifice_fly) > 0 ? ($away_team_season_stat->hit + $away_team_season_stat->sum_bb) / ($away_team_season_stat->ab + $away_team_season_stat->sum_bb + $away_team_season_stat->sacrifice_fly) : 0;
        $away_team_season_slugging_average = $away_team_season_stat->ab > 0 ? $away_team_season_stat->total_base / $away_team_season_stat->ab : 0;
        $away_team_season_ops = $away_team_season_obp + $away_team_season_slugging_average;
        $away_team_season_stat->obp = $away_team_season_obp;
        $away_team_season_stat->slugging_average = $away_team_season_slugging_average;
        $away_team_season_stat->ops = $away_team_season_ops;

        $away_team_season_stat->save();

        $home_team_total_stat = TeamTotalStat::firstOrNew(['baseball_team_id' => $game->home_team_id]);
        $away_team_total_stat = TeamTotalStat::firstOrNew(['baseball_team_id' => $game->away_team_id]);

        foreach (['score', 'damage', 'ab', 'out', 'hit', 'home_run', 'total_base', 'sum_bb', 'bb', 'hb', 'ibb', 'sacrifice_hit', 'sacrifice_fly'] as $key) {
            $home_team_total_stat->$key += $home_team_stat->$key;
            $away_team_total_stat->$key += $away_team_stat->$key;
        }

        $home_team_total_stat->game += 1;
        $away_team_total_stat->game += 1;
        $home_team_total_stat->win += $home_team_stat->is_win ? 1 : 0;
        $away_team_total_stat->win += $away_team_stat->is_win ? 1 : 0;
        $home_team_total_stat->lose += $home_team_stat->is_win ? 0 : 1;
        $away_team_total_stat->lose += $away_team_stat->is_win ? 0 : 1;
        $home_team_total_stat->win_rate = ($home_team_total_stat->game > 0) ? round($home_team_total_stat->win / $home_team_total_stat->game, 3) : 0;
        $away_team_total_stat->win_rate = ($away_team_total_stat->game > 0) ? round($away_team_total_stat->win / $away_team_total_stat->game, 3) : 0;
        $home_team_total_stat->batting_average = ($home_team_total_stat->ab > 0) ? round($home_team_total_stat->hit / $home_team_total_stat->ab, 3) : 0;
        $away_team_total_stat->batting_average = ($away_team_total_stat->ab > 0) ? round($away_team_total_stat->hit / $away_team_total_stat->ab, 3) : 0;
        $home_team_total_stat->defense_rate = ($home_team_total_stat->out > 0) ? round($home_team_total_stat->damage * 27 / $home_team_total_stat->out, 2) : 999.99;
        $away_team_total_stat->defense_rate = ($away_team_total_stat->out > 0) ? round($away_team_total_stat->damage * 27 / $away_team_total_stat->out, 2) : 999.99;

        // obp,slugging_average,opsの計算式と代入($home,$away両方)
        $home_team_total_obp = ($home_team_total_stat->ab + $home_team_total_stat->sum_bb + $home_team_total_stat->sacrifice_fly) > 0 ? ($home_team_total_stat->hit + $home_team_total_stat->sum_bb) / ($home_team_total_stat->ab + $home_team_total_stat->sum_bb + $home_team_total_stat->sacrifice_fly) : 0;
        $home_team_total_slugging_average = $home_team_total_stat->ab > 0 ? $home_team_total_stat->total_base / $home_team_total_stat->ab : 0;
        $home_team_total_ops = $home_team_total_obp + $home_team_total_slugging_average;
        $home_team_total_stat->obp = $home_team_total_obp;
        $home_team_total_stat->slugging_average = $home_team_total_slugging_average;
        $home_team_total_stat->ops = $home_team_total_ops;

        $away_team_total_obp = ($away_team_total_stat->ab + $away_team_total_stat->sum_bb + $away_team_total_stat->sacrifice_fly) > 0 ? ($away_team_total_stat->hit + $away_team_total_stat->sum_bb) / ($away_team_total_stat->ab + $away_team_total_stat->sum_bb + $away_team_total_stat->sacrifice_fly) : 0;
        $away_team_total_slugging_average = $away_team_total_stat->ab > 0 ? $away_team_total_stat->total_base / $away_team_total_stat->ab : 0;
        $away_team_total_ops = $away_team_total_obp + $away_team_total_slugging_average;
        $away_team_total_stat->obp = $away_team_total_obp;
        $away_team_total_stat->slugging_average = $away_team_total_slugging_average;
        $away_team_total_stat->ops = $away_team_total_ops;
        

        $home_team_total_stat->save();
        $away_team_total_stat->save();

        $this->updateSeasonStats($game->season->id);
        $this->updateTotalStats($game->season->league->id);

        return redirect()->route('games.index')->with('success', '試合を完了しました。');
    }

    private function updateSeasonStats($season_id)
    {
        // シーズンの全チームの成績を取得
        $teams = TeamSeasonStat::where('season_id', $season_id)
            ->orderByDesc('win_rate') // 勝率順に並び替え
            ->get();

        $first_team = $teams->first(); // 首位チーム
        if (!$first_team) return;

        $rank = 1; // 順位
        foreach ($teams as $team) {
            // 貯金を計算
            $team->bank = $team->win - $team->lose;
            
            // 順位を設定
            $team->rank = $rank;

            // ゲーム差を計算（首位チームと比較）
            $team->lead = (($first_team->win - $team->win) + ($team->lose - $first_team->lose)) / 2;

            $team->save();
            $rank++;
        }
    }

    private function updateTotalStats($league_id)
    {
        // シーズンの全チームの成績を取得
        $teams = TeamTotalStat::whereHas('baseballTeam', function ($query) use ($league_id) {
            $query->where('league_id', $league_id);
        })->orderBy('win_rate')->get();

        if ($teams->isEmpty()) {
            return response()->json(['message' => 'No teams found for this league'], 404);
        }

        $top_win_rate_team = $teams->first();

        foreach ($teams as $team) {
            // 貯金を更新
            $team->bank = $team->win - $team->lose;

            // ゲーム差を計算（首位チームと比較）
            $team->lead = (($top_win_rate_team->win - $team->win) + ($team->lose - $top_win_rate_team->lose)) / 2;

            $team->save();
        }

        return response()->json(['message' => 'Total stats updated for league ID: ' . $league_id]);
    }

    public function game_reset(Game $game) {
        if (!$game->is_finished) {
            return;
        }
        $game->is_finished = false;
        $game->home_score = 0;
        $game->away_score = 0;
        $game->save();

        $home_team_stat = GameTeamStat::where([
            'game_id' => $game->id,
            'baseball_team_id' => $game->home_team_id
        ])->first();
        $away_team_stat = GameTeamStat::where([
            'game_id' => $game->id,
            'baseball_team_id' => $game->away_team_id
        ])->first();

        $home_team_season_stat = TeamSeasonStat::where([
            'season_id' => $game->season->id,
            'baseball_team_id' => $game->home_team_id,
        ])->first();
        
        $away_team_season_stat = TeamSeasonStat::where([
            'season_id' => $game->season->id,
            'baseball_team_id' => $game->away_team_id,
        ])->first();

        $home_team_season_stat->game -= 1;
        $home_team_season_stat->win -= $home_team_stat->is_win ? 1 : 0;
        $home_team_season_stat->lose -= $home_team_stat->is_win ? 0 : 1;
        $home_team_season_stat->score -= $home_team_stat->score;
        $home_team_season_stat->damage -= $home_team_stat->damage;
        $home_team_season_stat->ab -= $home_team_stat->ab;
        $home_team_season_stat->out -= $home_team_stat->out;
        $home_team_season_stat->hit -= $home_team_stat->hit;
        $home_team_season_stat->home_run -= $home_team_stat->home_run;
        $home_team_season_stat->total_base -= $home_team_stat->total_base;
        $home_team_season_stat->sum_bb -= $home_team_stat->sum_bb;
        $home_team_season_stat->bb -= $home_team_stat->bb;
        $home_team_season_stat->hb -= $home_team_stat->hb;
        $home_team_season_stat->ibb -= $home_team_stat->ibb;
        $home_team_season_stat->sacrifice_hit -= $home_team_stat->sacrifice_hit;
        $home_team_season_stat->sacrifice_fly -= $home_team_stat->sacrifice_fly;

        // obp,slugging_average,opsの計算式と代入 
        $home_team_season_obp = ($home_team_season_stat->ab + $home_team_season_stat->sum_bb + $home_team_season_stat->sacrifice_fly) > 0 ? ($home_team_season_stat->hit + $home_team_season_stat->sum_bb) / ($home_team_season_stat->ab + $home_team_season_stat->sum_bb + $home_team_season_stat->sacrifice_fly) : 0;
        $home_team_season_slugging_average = $home_team_season_stat->ab > 0 ? $home_team_season_stat->total_base / $home_team_season_stat->ab : 0;
        $home_team_season_ops = $home_team_season_obp + $home_team_season_slugging_average;
        $home_team_season_stat->obp = $home_team_season_obp;
        $home_team_season_stat->slugging_average = $home_team_season_slugging_average;
        $home_team_season_stat->ops = $home_team_season_ops;

        $home_team_season_stat->win_rate = ($home_team_season_stat->game > 0) ? round($home_team_season_stat->win / $home_team_season_stat->game, 3) : 1;
        $home_team_season_stat->batting_average = ($home_team_season_stat->ab > 0) ? round($home_team_season_stat->hit / $home_team_season_stat->ab, 3) : 1;
        $home_team_season_stat->defense_rate = ($home_team_season_stat->out > 0) ? round($home_team_season_stat->damage * 27 / $home_team_season_stat->out, 2) : 1;
        $home_team_season_stat->save();

        $away_team_season_stat->game -= 1;
        $away_team_season_stat->win -= $away_team_stat->is_win ? 1 : 0;
        $away_team_season_stat->lose -= $away_team_stat->is_win ? 0 : 1;
        $away_team_season_stat->score -= $away_team_stat->score;
        $away_team_season_stat->damage -= $away_team_stat->damage;
        $away_team_season_stat->ab -= $away_team_stat->ab;
        $away_team_season_stat->out -= $away_team_stat->out;
        $away_team_season_stat->hit -= $away_team_stat->hit;
        $away_team_season_stat->home_run -= $away_team_stat->home_run;
        $away_team_season_stat->total_base -= $away_team_stat->total_base;
        $away_team_season_stat->sum_bb -= $away_team_stat->sum_bb;
        $away_team_season_stat->bb -= $away_team_stat->bb;
        $away_team_season_stat->hb -= $away_team_stat->hb;
        $away_team_season_stat->ibb -= $away_team_stat->ibb;
        $away_team_season_stat->sacrifice_hit -= $away_team_stat->sacrifice_hit;
        $away_team_season_stat->sacrifice_fly -= $away_team_stat->sacrifice_fly;

        // obp,slugging_average,opsの計算式と代入 
        $away_team_season_obp = ($away_team_season_stat->ab + $away_team_season_stat->sum_bb + $away_team_season_stat->sacrifice_fly) > 0 ? ($away_team_season_stat->hit + $away_team_season_stat->sum_bb) / ($away_team_season_stat->ab + $away_team_season_stat->sum_bb + $away_team_season_stat->sacrifice_fly) : 0;
        $away_team_season_slugging_average = $away_team_season_stat->ab > 0 ? $away_team_season_stat->total_base / $away_team_season_stat->ab : 0;
        $away_team_season_ops = $away_team_season_obp + $away_team_season_slugging_average;
        $away_team_season_stat->obp = $away_team_season_obp;
        $away_team_season_stat->slugging_average = $away_team_season_slugging_average;
        $away_team_season_stat->ops = $away_team_season_ops;

        $away_team_season_stat->win_rate = ($away_team_season_stat->game > 0) ? round($away_team_season_stat->win / $away_team_season_stat->game, 3) : 1;
        $away_team_season_stat->batting_average = ($away_team_season_stat->ab > 0) ? round($away_team_season_stat->hit / $away_team_season_stat->ab, 3) : 1;
        $away_team_season_stat->defense_rate = ($away_team_season_stat->out > 0) ? round($away_team_season_stat->damage * 27 / $away_team_season_stat->out, 2) : 1;
        $away_team_season_stat->save();

        $home_team_total_stat = TeamTotalStat::where(['baseball_team_id' => $game->home_team_id])->first();
        $away_team_total_stat = TeamTotalStat::where(['baseball_team_id' => $game->away_team_id])->first();

        foreach (['score', 'damage', 'ab', 'out', 'hit', 'home_run', 'total_base', 'sum_bb', 'bb', 'hb', 'ibb', 'sacrifice_hit', 'sacrifice_fly'] as $key) {
            $home_team_total_stat->$key -= $home_team_stat->$key;
            $away_team_total_stat->$key -= $away_team_stat->$key;
        }

        $home_team_total_stat->game -= 1;
        $away_team_total_stat->game -= 1;
        $home_team_season_stat->win -= $home_team_stat->is_win ? 1 : 0;
        $away_team_season_stat->win -= $away_team_stat->is_win ? 1 : 0;
        $home_team_season_stat->lose -= $home_team_stat->is_win ? 0 : 1;
        $away_team_season_stat->lose -= $away_team_stat->is_win ? 0 : 1;
        $home_team_total_stat->win_rate = ($home_team_total_stat->game > 0) ? round($home_team_total_stat->win / $home_team_total_stat->game, 3) : 0;
        $away_team_total_stat->win_rate = ($away_team_total_stat->game > 0) ? round($away_team_total_stat->win / $away_team_total_stat->game, 3) : 0;

        // obp,slugging_average,opsの計算式と代入($home,$away両方) 
        $home_team_total_obp = ($home_team_total_stat->ab + $home_team_total_stat->sum_bb + $home_team_total_stat->sacrifice_fly) > 0 ? ($home_team_total_stat->hit + $home_team_total_stat->sum_bb) / ($home_team_total_stat->ab + $home_team_total_stat->sum_bb + $home_team_total_stat->sacrifice_fly) : 0;
        $home_team_total_slugging_average = $home_team_total_stat->ab > 0 ? $home_team_total_stat->total_base / $home_team_total_stat->ab : 0;
        $home_team_total_ops = $home_team_total_obp + $home_team_total_slugging_average;
        $home_team_total_stat->obp = $home_team_total_obp;
        $home_team_total_stat->slugging_average = $home_team_total_slugging_average;
        $home_team_total_stat->ops = $home_team_total_ops;

        $away_team_total_obp = ($away_team_total_stat->ab + $away_team_total_stat->sum_bb + $away_team_total_stat->sacrifice_fly) > 0 ? ($away_team_total_stat->hit + $away_team_total_stat->sum_bb) / ($away_team_total_stat->ab + $away_team_total_stat->sum_bb + $away_team_total_stat->sacrifice_fly) : 0;
        $away_team_total_slugging_average = $away_team_total_stat->ab > 0 ? $away_team_total_stat->total_base / $away_team_total_stat->ab : 0;
        $away_team_total_ops = $away_team_total_obp + $away_team_total_slugging_average;
        $away_team_total_stat->obp = $away_team_total_obp;
        $away_team_total_stat->slugging_average = $away_team_total_slugging_average;
        $away_team_total_stat->ops = $away_team_total_ops;

        $home_team_total_stat->batting_average = ($home_team_total_stat->ab > 0) ? round($home_team_total_stat->hit / $home_team_total_stat->ab, 3) : 0;
        $away_team_total_stat->batting_average = ($away_team_total_stat->ab > 0) ? round($away_team_total_stat->hit / $away_team_total_stat->ab, 3) : 0;
        $home_team_total_stat->defense_rate = ($home_team_total_stat->out > 0) ? round($home_team_total_stat->damage * 27 / $home_team_total_stat->out, 2) : 999.99;
        $away_team_total_stat->defense_rate = ($away_team_total_stat->out > 0) ? round($away_team_total_stat->damage * 27 / $away_team_total_stat->out, 2) : 999.99;
        $home_team_total_stat->save();
        $away_team_total_stat->save();

        GameTeamStat::where('game_id', $game->id)->delete();
        $this->updateSeasonStats($game->season->id);
        $this->updateTotalStats($game->season->league->id);

        return redirect()->route('games.index')->with('success', '試合情報をリセットしました。');
    }
}
