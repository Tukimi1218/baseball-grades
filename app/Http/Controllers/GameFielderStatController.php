<?php

namespace App\Http\Controllers;

use App\Models\BaseballTeam;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Player;
use App\Models\GameFielderStat;
use App\Models\FielderSeasonStat;
use App\Models\FielderTotalStat;
use App\Models\GameTeamStat;

class GameFielderStatController extends Controller
{
    public function create(Request $request, Game $game) {
        $baseball_team_id = $request->baseball_team_id;
        $registered_player_ids = GameFielderStat::where('game_id', $game->id)->pluck('player_id')->toArray();

        $players = Player::where('baseball_team_id', $baseball_team_id)
            ->where('player_type', '野手')
            ->where('retirement', false)
            ->whereNotIn('id', $registered_player_ids)->get();

        return view('games.fielder_create', compact('game', 'players', 'baseball_team_id'));
    }

    public function store(Request $request, Game $game) {
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'baseball_team_id' => 'required|exists:baseball_teams,id',
            'batting_order' => 'required|numeric|min:1',
            'single' => 'required|integer|min:0',
            'double' => 'required|integer|min:0',
            'triple' => 'required|integer|min:0',
            'home_run' => 'required|integer|min:0',
            'rbi' => 'required|integer|min:0',
            'strikeout' => 'required|integer|min:0',
            'bb' => 'required|integer|min:0',
            'hb' => 'required|integer|min:0',
            'ibb' => 'required|integer|min:0',
            'sacrifice_hit' => 'required|integer|min:0',
            'sacrifice_fly' => 'required|integer|min:0',
            'double_play' => 'required|integer|min:0',
            'other_out' => 'required|integer|min:0',
        ]);
        
        $baseball_team_id = $request->baseball_team_id;
        $sum_bb = $request->bb + $request->hb + $request->ibb;
        $hit = $request->single + $request->double + $request->triple + $request->home_run;
        $ab = $hit + $request->strikeout + $request->double_play + $request->other_out;
        $plate = $ab + $sum_bb + $request->sacrifice_hit + $request->sacrifice_fly;
        $total_base = $request->single * 1 + $request->double * 2 + $request->triple * 3 + $request->home_run * 4;

        $season_stat = FielderSeasonStat::where([
            'player_id' => $request->player_id,
            'season_id' => $game->season->id,
            'baseball_team_id' => $baseball_team_id,
        ])->first();

        $season_stat->increment('game');
        $season_stat->increment('ab', $ab);
        $season_stat->increment('plate', $plate);
        $season_stat->increment('hit', $hit);
        $season_stat->increment('single', $request->single);
        $season_stat->increment('double', $request->double);
        $season_stat->increment('triple', $request->triple);
        $season_stat->increment('home_run', $request->home_run);
        $season_stat->increment('total_base', $total_base);
        $season_stat->increment('rbi', $request->rbi);
        $season_stat->increment('strikeout', $request->strikeout);
        $season_stat->increment('sum_bb', $sum_bb);
        $season_stat->increment('bb', $request->bb);
        $season_stat->increment('hb', $request->hb);
        $season_stat->increment('ibb', $request->ibb);
        $season_stat->increment('sacrifice_hit', $request->sacrifice_hit);
        $season_stat->increment('sacrifice_fly', $request->sacrifice_fly);
        $season_stat->increment('double_play', $request->double_play);
        $season_stat->increment('other_out', $request->other_out);

        $batting_average = $season_stat->ab > 0 ? $season_stat->hit / $season_stat->ab : 0;
        $strikeout_rate = $season_stat->plate > 0 ? $season_stat->strikeout / $season_stat->plate : 0;
        $obp = ($season_stat->ab + $season_stat->sum_bb + $season_stat->sacrifice_fly) > 0 ? ($season_stat->hit + $season_stat->sum_bb) / ($season_stat->ab + $season_stat->sum_bb + $season_stat->sacrifice_fly) : 0;
        $slugging_average = $season_stat->ab > 0 ? $season_stat->total_base / $season_stat->ab : 0;
        $ops = $obp + $slugging_average;

        $season_stat->batting_average = $batting_average;
        $season_stat->strikeout_rate = $strikeout_rate;
        $season_stat->obp = $obp;
        $season_stat->slugging_average = $slugging_average;
        $season_stat->ops = $ops;
        $season_stat->save();

        GameFielderStat::create([
            'game_id' => $game->id,
            'player_id' => $request->player_id,
            'baseball_team_id' => $baseball_team_id,
            'batting_order' => $request->batting_order,
            'batting_average' => $batting_average,
            'plate' => $plate,
            'ab' => $ab,
            'hit' => $hit,
            'single' => $request->single,
            'double' => $request->double,
            'triple' => $request->triple,
            'home_run' => $request->home_run,
            'total_base' => $total_base,
            'rbi' => $request->rbi,
            'strikeout' => $request->strikeout,
            'sum_bb' => $sum_bb,
            'bb' => $request->bb,
            'hb' => $request->hb,
            'ibb' => $request->ibb,
            'sacrifice_hit' => $request->sacrifice_hit,
            'sacrifice_fly' => $request->sacrifice_fly,
            'double_play' => $request->double_play,
            'other_out' => $request->other_out,
            'obp' => $obp,
            'slugging_average' => $slugging_average,
            'ops' => $ops,
        ]);

        $total_stat = FielderTotalStat::where('player_id', $request->player_id)->first();

        $total_stat->increment('game');
        $total_stat->increment('ab', $ab);
        $total_stat->increment('plate', $plate);
        $total_stat->increment('hit', $hit);
        $total_stat->increment('single', $request->single);
        $total_stat->increment('double', $request->double);
        $total_stat->increment('triple', $request->triple);
        $total_stat->increment('home_run', $request->home_run);
        $total_stat->increment('total_base', $total_base);
        $total_stat->increment('rbi', $request->rbi);
        $total_stat->increment('strikeout', $request->strikeout);
        $total_stat->increment('sum_bb', $sum_bb);
        $total_stat->increment('bb', $request->bb);
        $total_stat->increment('hb', $request->hb);
        $total_stat->increment('ibb', $request->ibb);
        $total_stat->increment('sacrifice_hit', $request->sacrifice_hit);
        $total_stat->increment('sacrifice_fly', $request->sacrifice_fly);
        $total_stat->increment('double_play', $request->double_play);
        $total_stat->increment('other_out', $request->other_out);

        $total_batting_average = $total_stat->ab > 0 ? $total_stat->hit / $total_stat->ab : 0;
        $total_strikeout_rate = $total_stat->plate > 0 ? $total_stat->strikeout / $total_stat->plate : 0;
        $total_obp = ($total_stat->ab + $total_stat->sum_bb + $total_stat->sacrifice_fly) > 0 ? ($total_stat->hit + $total_stat->sum_bb) / ($total_stat->ab + $total_stat->sum_bb + $total_stat->sacrifice_fly) : 0;
        $total_slugging_average = $total_stat->ab > 0 ? $total_stat->total_base / $total_stat->ab : 0;
        $total_ops = $total_obp + $total_slugging_average;

        $total_stat->batting_average = $total_batting_average;
        $total_stat->strikeout_rate = $total_strikeout_rate;
        $total_stat->obp = $total_obp;
        $total_stat->slugging_average = $total_slugging_average;
        $total_stat->ops = $total_ops;
        $total_stat->save();

        return redirect()->route('games.show', $game->id)->with('success', '野手成績を登録しました。');
    }

    public function edit($id) {
        $game_fielder_stat = GameFielderStat::findOrFail($id);

        return view('games.fielder_edit', compact('game_fielder_stat'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'batting_order' => 'required|numeric|min:1',
            'single' => 'required|integer|min:0',
            'double' => 'required|integer|min:0',
            'triple' => 'required|integer|min:0',
            'home_run' => 'required|integer|min:0',
            'rbi' => 'required|integer|min:0',
            'strikeout' => 'required|integer|min:0',
            'bb' => 'required|integer|min:0',
            'hb' => 'required|integer|min:0',
            'ibb' => 'required|integer|min:0',
            'sacrifice_hit' => 'required|integer|min:0',
            'sacrifice_fly' => 'required|integer|min:0',
            'double_play' => 'required|integer|min:0',
            'other_out' => 'required|integer|min:0',
        ]);

        $original_gama_stat = GameFielderStat::findOrFail($id);

        $season_stat = FielderSeasonStat::where([
            'player_id' => $original_gama_stat->player->id,
            'season_id' => $original_gama_stat->game->season->id,
            'baseball_team_id' => $original_gama_stat->baseballTeam->id,
        ])->first();

        $season_stat->decrement('game');
        $season_stat->decrement('ab', $original_gama_stat->ab);
        $season_stat->decrement('plate', $original_gama_stat->plate);
        $season_stat->decrement('hit', $original_gama_stat->hit);
        $season_stat->decrement('single', $original_gama_stat->single);
        $season_stat->decrement('double', $original_gama_stat->double);
        $season_stat->decrement('triple', $original_gama_stat->triple);
        $season_stat->decrement('home_run', $original_gama_stat->home_run);
        $season_stat->decrement('total_base', $original_gama_stat->total_base);
        $season_stat->decrement('rbi', $original_gama_stat->rbi);
        $season_stat->decrement('strikeout', $original_gama_stat->strikeout);
        $season_stat->decrement('sum_bb', $original_gama_stat->sum_bb);
        $season_stat->decrement('bb', $original_gama_stat->bb);
        $season_stat->decrement('hb', $original_gama_stat->hb);
        $season_stat->decrement('ibb', $original_gama_stat->ibb);
        $season_stat->decrement('sacrifice_hit', $original_gama_stat->sacrifice_hit);
        $season_stat->decrement('sacrifice_fly', $original_gama_stat->sacrifice_fly);
        $season_stat->decrement('double_play', $original_gama_stat->double_play);
        $season_stat->decrement('other_out', $original_gama_stat->other_out);

        $original_batting_average = $season_stat->ab > 0 ? $season_stat->hit / $season_stat->ab : 0;
        $original_strikeout_rate = $season_stat->plate > 0 ? $season_stat->strikeout / $season_stat->plate : 0;
        $original_obp = ($season_stat->ab + $season_stat->sum_bb + $season_stat->sacrifice_fly) > 0 ? ($season_stat->hit + $season_stat->sum_bb) / ($season_stat->ab + $season_stat->sum_bb + $season_stat->sacrifice_fly) : 0;
        $original_slugging_average = $season_stat->ab > 0 ? $season_stat->total_base / $season_stat->ab : 0;
        $original_ops = $original_obp + $original_slugging_average;

        $season_stat->batting_average = $original_batting_average;
        $season_stat->strikeout_rate = $original_strikeout_rate;
        $season_stat->obp = $original_obp;
        $season_stat->slugging_average = $original_slugging_average;
        $season_stat->ops = $original_ops;
        $season_stat->save();

        $total_stat = FielderTotalStat::where('player_id', $original_gama_stat->player->id)->first();

        $total_stat->decrement('game');
        $total_stat->decrement('ab', $original_gama_stat->ab);
        $total_stat->decrement('plate', $original_gama_stat->plate);
        $total_stat->decrement('hit', $original_gama_stat->hit);
        $total_stat->decrement('single', $original_gama_stat->single);
        $total_stat->decrement('double', $original_gama_stat->double);
        $total_stat->decrement('triple', $original_gama_stat->triple);
        $total_stat->decrement('home_run', $original_gama_stat->home_run);
        $total_stat->decrement('total_base', $original_gama_stat->total_base);
        $total_stat->decrement('rbi', $original_gama_stat->rbi);
        $total_stat->decrement('strikeout', $original_gama_stat->strikeout);
        $total_stat->decrement('sum_bb', $original_gama_stat->sum_bb);
        $total_stat->decrement('bb', $original_gama_stat->bb);
        $total_stat->decrement('hb', $original_gama_stat->hb);
        $total_stat->decrement('ibb', $original_gama_stat->ibb);
        $total_stat->decrement('sacrifice_hit', $original_gama_stat->sacrifice_hit);
        $total_stat->decrement('sacrifice_fly', $original_gama_stat->sacrifice_fly);
        $total_stat->decrement('double_play', $original_gama_stat->double_play);
        $total_stat->decrement('other_out', $original_gama_stat->other_out);

        $original_total_batting_average = $total_stat->ab > 0 ? $total_stat->hit / $total_stat->ab : 0;
        $original_total_strikeout_rate = $total_stat->plate > 0 ? $total_stat->strikeout / $total_stat->plate : 0;
        $original_total_obp = ($total_stat->ab + $total_stat->sum_bb + $total_stat->sacrifice_fly) > 0 ? ($total_stat->hit + $total_stat->sum_bb) / ($total_stat->ab + $total_stat->sum_bb + $total_stat->sacrifice_fly) : 0;
        $original_total_slugging_average = $total_stat->ab > 0 ? $total_stat->total_base / $total_stat->ab : 0;
        $original_total_ops = $original_total_obp + $original_total_slugging_average;

        $total_stat->batting_average = $original_total_batting_average;
        $total_stat->strikeout_rate = $original_total_strikeout_rate;
        $total_stat->obp = $original_total_obp;
        $total_stat->slugging_average = $original_total_slugging_average;
        $total_stat->ops = $original_total_ops;
        $total_stat->save();

        $sum_bb = $request->bb + $request->hb + $request->ibb;
        $hit = $request->single + $request->double + $request->triple + $request->home_run;
        $ab = $hit + $request->strikeout + $request->double_play + $request->other_out;
        $plate = $ab + $sum_bb + $request->sacrifice_hit + $request->sacrifice_fly;
        $total_base = $request->single * 1 + $request->double * 2 + $request->triple * 3 + $request->home_run * 4;

        $season_stat->increment('game');
        $season_stat->increment('ab', $ab);
        $season_stat->increment('plate', $plate);
        $season_stat->increment('hit', $hit);
        $season_stat->increment('single', $request->single);
        $season_stat->increment('double', $request->double);
        $season_stat->increment('triple', $request->triple);
        $season_stat->increment('home_run', $request->home_run);
        $season_stat->increment('total_base', $total_base);
        $season_stat->increment('rbi', $request->rbi);
        $season_stat->increment('strikeout', $request->strikeout);
        $season_stat->increment('sum_bb', $sum_bb);
        $season_stat->increment('bb', $request->bb);
        $season_stat->increment('hb', $request->hb);
        $season_stat->increment('ibb', $request->ibb);
        $season_stat->increment('sacrifice_hit', $request->sacrifice_hit);
        $season_stat->increment('sacrifice_fly', $request->sacrifice_fly);
        $season_stat->increment('double_play', $request->double_play);
        $season_stat->increment('other_out', $request->other_out);

        $batting_average = $season_stat->ab > 0 ? $season_stat->hit / $season_stat->ab : 0;
        $strikeout_rate = $season_stat->plate > 0 ? $season_stat->strikeout / $season_stat->plate : 0;
        $obp = ($season_stat->ab + $season_stat->sum_bb + $season_stat->sacrifice_fly) > 0 ? ($season_stat->hit + $season_stat->sum_bb) / ($season_stat->ab + $season_stat->sum_bb + $season_stat->sacrifice_fly) : 0;
        $slugging_average = $season_stat->ab > 0 ? $season_stat->total_base / $season_stat->ab : 0;
        $ops = $obp + $slugging_average;

        $season_stat->batting_average = $batting_average;
        $season_stat->strikeout_rate = $strikeout_rate;
        $season_stat->obp = $obp;
        $season_stat->slugging_average = $slugging_average;
        $season_stat->ops = $ops;
        $season_stat->save();

        $game_stat = $original_gama_stat->update([
            'batting_order' => $request->batting_order,
            'batting_average' => $batting_average,
            'plate' => $plate,
            'ab' => $ab,
            'hit' => $hit,
            'single' => $request->single,
            'double' => $request->double,
            'triple' => $request->triple,
            'home_run' => $request->home_run,
            'total_base' => $total_base,
            'rbi' => $request->rbi,
            'strikeout' => $request->strikeout,
            'sum_bb' => $sum_bb,
            'bb' => $request->bb,
            'hb' => $request->hb,
            'ibb' => $request->ibb,
            'sacrifice_hit' => $request->sacrifice_hit,
            'sacrifice_fly' => $request->sacrifice_fly,
            'double_play' => $request->double_play,
            'other_out' => $request->other_out,
            'obp' => $obp,
            'slugging_average' => $slugging_average,
            'ops' => $ops,
        ]);

        $total_stat->increment('game');
        $total_stat->increment('ab', $ab);
        $total_stat->increment('plate', $plate);
        $total_stat->increment('hit', $hit);
        $total_stat->increment('single', $request->single);
        $total_stat->increment('double', $request->double);
        $total_stat->increment('triple', $request->triple);
        $total_stat->increment('home_run', $request->home_run);
        $total_stat->increment('total_base', $total_base);
        $total_stat->increment('rbi', $request->rbi);
        $total_stat->increment('strikeout', $request->strikeout);
        $total_stat->increment('sum_bb', $sum_bb);
        $total_stat->increment('bb', $request->bb);
        $total_stat->increment('hb', $request->hb);
        $total_stat->increment('ibb', $request->ibb);
        $total_stat->increment('sacrifice_hit', $request->sacrifice_hit);
        $total_stat->increment('sacrifice_fly', $request->sacrifice_fly);
        $total_stat->increment('double_play', $request->double_play);
        $total_stat->increment('other_out', $request->other_out);

        $total_batting_average = $total_stat->ab > 0 ? $total_stat->hit / $total_stat->ab : 0;
        $total_strikeout_rate = $total_stat->plate > 0 ? $total_stat->strikeout / $total_stat->plate : 0;
        $total_obp = ($total_stat->ab + $total_stat->sum_bb + $total_stat->sacrifice_fly) > 0 ? ($total_stat->hit + $total_stat->sum_bb) / ($total_stat->ab + $total_stat->sum_bb + $total_stat->sacrifice_fly) : 0;
        $total_slugging_average = $total_stat->ab > 0 ? $total_stat->total_base / $total_stat->ab : 0;
        $total_ops = $total_obp + $total_slugging_average;

        $total_stat->batting_average = $total_batting_average;
        $total_stat->strikeout_rate = $total_strikeout_rate;
        $total_stat->obp = $total_obp;
        $total_stat->slugging_average = $total_slugging_average;
        $total_stat->ops = $total_ops;
        $total_stat->save();

        return redirect()->route('games.show', $original_gama_stat->game_id)->with('success', '野手成績を更新しました。');
    }
}
