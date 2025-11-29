<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Player;
use App\Models\GamePitcherStat;
use App\Models\PitcherSeasonStat;
use App\Models\PitcherTotalStat;

class GamePitcherStatController extends Controller
{
    public function create(Request $request, Game $game) {
        $baseball_team_id = $request->baseball_team_id;
        $registered_player_ids = GamePitcherStat::where('game_id', $game->id)->pluck('player_id')->toArray();

        $players = Player::where('baseball_team_id', $baseball_team_id)
            ->where('player_type', '投手')
            ->where('retirement', false)
            ->whereNotIn('id', $registered_player_ids)->get();

        return view('games.pitcher_create', compact('game', 'players', 'baseball_team_id'));
    }

    public function store(Request $request, Game $game) {
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'baseball_team_id' => 'required|exists:baseball_teams,id',
            'appearance_order' => 'nullable|numeric',
            'inning' => 'required|numeric',
            'damage' => 'required|integer|min:0',
            'batter' => 'required|integer|min:0',
            'single' => 'required|integer|min:0',
            'home_run' => 'required|integer|min:0',
            'strikeout' => 'required|integer|min:0',
            'bb' => 'required|integer|min:0',
            'hb' => 'required|integer|min:0',
            'wp' => 'required|integer|min:0',
            'bork' => 'required|integer|min:0',
            'starter' => 'boolean',
            'cg' => 'boolean',
            'shutout' => 'boolean',
            'qs' => 'boolean',
            'hqs' => 'boolean',
            'win' => 'boolean',
            'lose' => 'boolean',
            'hold' => 'boolean',
            'save' => 'boolean',
        ]);

        $player_id = $request->player_id;
        $baseball_team_id = $request->baseball_team_id;
        $inning = $request->inning;
        $out = (floor($inning) * 3) + ($inning - floor($inning)) * 10;
        $sum_bb = $request->bb + $request->hb;
        $hit = $request->single + $request->home_run;
        $starter = $request->input('starter', 0);
        $cg = $request->input('cg', 0);
        $shutout = $request->input('shutout', 0);
        $qs = $request->input('qs', 0);
        $hqs = $request->input('hqs', 0);
        $win = $request->input('win', 0);
        $lose = $request->input('lose', 0);
        $hold = $request->input('hold', 0);
        $save = $request->input('save', 0);

        $season_stat = PitcherSeasonStat::where([
            'player_id' => $player_id,
            'season_id' => $game->season->id,
            'baseball_team_id' => $baseball_team_id,
        ])->first();

        $season_stat->increment('pitching');
        $season_stat->increment('out', $out);
        $season_stat->increment('damage', $request->damage);
        if ($starter) $season_stat->increment('starter');
        if ($cg) $season_stat->increment('cg');
        if ($shutout) $season_stat->increment('shutout');
        if ($qs) $season_stat->increment('qs');
        if ($hqs) $season_stat->increment('hqs');
        if ($win) $season_stat->increment('win');
        if ($lose) $season_stat->increment('lose');
        if ($hold) $season_stat->increment('hold');
        if ($save) $season_stat->increment('save');
        $season_stat->increment('strikeout', $request->strikeout);
        $season_stat->increment('sum_bb', $sum_bb);
        $season_stat->increment('bb', $request->bb);
        $season_stat->increment('hb', $request->hb);
        $season_stat->increment('wp', $request->wp);
        $season_stat->increment('bork', $request->bork);
        $season_stat->increment('batter', $request->batter);
        $season_stat->increment('single', $request->single);
        $season_stat->increment('home_run', $request->home_run);
        $season_stat->increment('hit', $hit);

        $defense_rate = ($season_stat->out > 0) ? ($season_stat->damage * 27) / $season_stat->out : 999.99;
        $win_rate = ($season_stat->win + $season_stat->lose > 0) ? $season_stat->win / ($season_stat->win + $season_stat->lose) : 0;
        $qs_rate = ($season_stat->starter > 0) ? ($season_stat->qs + $season_stat->hqs) / $season_stat->starter : 0;
        $strikeout_rate = ($season_stat->out > 0) ? ($season_stat->strikeout * 27) / $season_stat->out : 27.000;
        $hit_rate = ($season_stat->batter - $season_stat->sum_bb > 0) ? $season_stat->hit / ($season_stat->batter - $season_stat->sum_bb) : 0;
        $k_bb = ($season_stat->bb > 0) ? $season_stat->strikeout / $season_stat->bb : 999.99;
        $whip = ($season_stat->out / 3 > 0) ? ($season_stat->bb + $season_stat->hit) / ($season_stat->out / 3) : 0;

        $season_stat->defense_rate = $defense_rate;
        $season_stat->win_rate = $win_rate;
        $season_stat->qs_rate = $qs_rate;
        $season_stat->strikeout_rate = $strikeout_rate;
        $season_stat->hit_rate = $hit_rate;
        $season_stat->k_bb = $k_bb;
        $season_stat->whip = $whip;
        $season_stat->save();

        GamePitcherStat::create([
            'game_id' => $game->id,
            'player_id' => $player_id,
            'baseball_team_id' => $baseball_team_id,
            'appearance_order' => $request->appearance_order,
            'defense_rate' => $defense_rate,
            'out' => $out,
            'damage' => $request->damage,
            'batter' => $request->batter,
            'single' => $request->single,
            'home_run' => $request->home_run,
            'hit' => $hit,
            'strikeout' => $request->strikeout,
            'sum_bb' => $sum_bb,
            'bb' => $request->bb,
            'hb' => $request->hb,
            'wp' => $request->wp,
            'bork' => $request->bork,
            'starter' => $starter,
            'cg' => $cg,
            'shutout' => $shutout,
            'qs' => $qs,
            'hqs' => $hqs,
            'win' => $win,
            'lose' => $lose,
            'hold' => $hold,
            'save' => $save,
        ]);

        $total_stat = PitcherTotalStat::where('player_id', $player_id)->first();

        $total_stat->increment('pitching');
        $total_stat->increment('out', $out);
        $total_stat->increment('damage', $request->damage);
        if ($starter) $total_stat->increment('starter');
        if ($cg) $total_stat->increment('cg');
        if ($shutout) $total_stat->increment('shutout');
        if ($qs) $total_stat->increment('qs');
        if ($hqs) $total_stat->increment('hqs');
        if ($win) $total_stat->increment('win');
        if ($lose) $total_stat->increment('lose');
        if ($hold) $total_stat->increment('hold');
        if ($save) $total_stat->increment('save');
        $total_stat->increment('strikeout', $request->strikeout);
        $total_stat->increment('sum_bb', $sum_bb);
        $total_stat->increment('bb', $request->bb);
        $total_stat->increment('hb', $request->hb);
        $total_stat->increment('wp', $request->wp);
        $total_stat->increment('bork', $request->bork);
        $total_stat->increment('batter', $request->batter);
        $total_stat->increment('single', $request->single);
        $total_stat->increment('home_run', $request->home_run);
        $total_stat->increment('hit', $hit);

        $total_defense_rate = ($total_stat->out > 0) ? ($total_stat->damage * 27) / $total_stat->out : 999.99;
        $total_win_rate = ($total_stat->win + $total_stat->lose > 0) ? $total_stat->win / ($total_stat->win + $total_stat->lose) : 0;
        $total_qs_rate = ($total_stat->starter > 0) ? ($total_stat->qs + $total_stat->hqs) / $total_stat->starter : 0;
        $total_strikeout_rate = ($total_stat->out > 0) ? ($total_stat->strikeout * 27) / $total_stat->out : 27.000;
        $total_hit_rate = ($total_stat->batter - $total_stat->sum_bb > 0) ? $total_stat->hit / ($total_stat->batter - $total_stat->sum_bb) : 0;
        $total_k_bb = ($total_stat->bb > 0) ? $total_stat->strikeout / $total_stat->bb : 999.99;
        $total_whip = ($total_stat->out / 3 > 0) ? ($total_stat->bb + $total_stat->hit) / ($total_stat->out / 3) : 0;

        $total_stat->defense_rate = $total_defense_rate;
        $total_stat->win_rate = $total_win_rate;
        $total_stat->qs_rate = $total_qs_rate;
        $total_stat->strikeout_rate = $total_strikeout_rate;
        $total_stat->hit_rate = $total_hit_rate;
        $total_stat->k_bb = $total_k_bb;
        $total_stat->whip = $total_whip;
        $total_stat->save();

        return redirect()->route('games.show', $game->id)->with('success', '投手成績を登録しました。');
    }

    public function edit($id) {
        $game_pitcher_stat = GamePitcherStat::findOrFail($id);

        return view('games.pitcher_edit', compact('game_pitcher_stat'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'appearance_order' => 'nullable|numeric',
            'inning' => 'required|numeric',
            'damage' => 'required|integer|min:0',
            'batter' => 'required|integer|min:0',
            'single' => 'required|integer|min:0',
            'home_run' => 'required|integer|min:0',
            'strikeout' => 'required|integer|min:0',
            'bb' => 'required|integer|min:0',
            'hb' => 'required|integer|min:0',
            'wp' => 'required|integer|min:0',
            'bork' => 'required|integer|min:0',
            'starter' => 'boolean',
            'cg' => 'boolean',
            'shutout' => 'boolean',
            'qs' => 'boolean',
            'hqs' => 'boolean',
            'win' => 'boolean',
            'lose' => 'boolean',
            'hold' => 'boolean',
            'save' => 'boolean',
        ]);

        $original_gama_stat = GamePitcherStat::findOrFail($id);

        $season_stat = PitcherSeasonStat::where([
            'player_id' => $original_gama_stat->player->id,
            'season_id' => $original_gama_stat->game->season->id,
            'baseball_team_id' => $original_gama_stat->player->baseballTeam->id,
        ])->first();

        $season_stat->decrement('pitching');
        $season_stat->decrement('out', $original_gama_stat->out);
        $season_stat->decrement('damage', $original_gama_stat->damage);
        if ($original_gama_stat->starter) $season_stat->decrement('starter');
        if ($original_gama_stat->cg) $season_stat->decrement('cg');
        if ($original_gama_stat->shutout) $season_stat->decrement('shutout');
        if ($original_gama_stat->qs) $season_stat->decrement('qs');
        if ($original_gama_stat->hqs) $season_stat->decrement('hqs');
        if ($original_gama_stat->win) $season_stat->decrement('win');
        if ($original_gama_stat->lose) $season_stat->decrement('lose');
        if ($original_gama_stat->hold) $season_stat->decrement('hold');
        if ($original_gama_stat->save) $season_stat->decrement('save');
        $season_stat->decrement('strikeout', $original_gama_stat->strikeout);
        $season_stat->decrement('sum_bb', $original_gama_stat->sum_bb);
        $season_stat->decrement('bb', $original_gama_stat->bb);
        $season_stat->decrement('hb', $original_gama_stat->hb);
        $season_stat->decrement('wp', $original_gama_stat->wp);
        $season_stat->decrement('bork', $original_gama_stat->bork);
        $season_stat->decrement('batter', $original_gama_stat->batter);
        $season_stat->decrement('single', $original_gama_stat->single);
        $season_stat->decrement('home_run', $original_gama_stat->home_run);
        $season_stat->decrement('hit', $original_gama_stat->hit);

        $original_defense_rate = ($season_stat->out > 0) ? ($season_stat->damage * 27) / $season_stat->out : 999.99;
        $original_win_rate = ($season_stat->win + $season_stat->lose > 0) ? $season_stat->win / ($season_stat->win + $season_stat->lose) : 0;
        $original_qs_rate = ($season_stat->starter > 0) ? ($season_stat->qs + $season_stat->hqs) / $season_stat->starter : 0;
        $original_strikeout_rate = ($season_stat->out > 0) ? ($season_stat->strikeout * 27) / $season_stat->out : 27.000;
        $original_hit_rate = ($season_stat->batter - $season_stat->sum_bb > 0) ? $season_stat->hit / ($season_stat->batter - $season_stat->sum_bb) : 0;
        $original_k_bb = ($season_stat->bb > 0) ? $season_stat->strikeout / $season_stat->bb : 999.99;
        $original_whip = ($season_stat->out / 3 > 0) ? ($season_stat->bb + $season_stat->hit) / ($season_stat->out / 3) : 0;

        $season_stat->defense_rate = $original_defense_rate;
        $season_stat->win_rate = $original_win_rate;
        $season_stat->qs_rate = $original_qs_rate;
        $season_stat->strikeout_rate = $original_strikeout_rate;
        $season_stat->hit_rate = $original_hit_rate;
        $season_stat->k_bb = $original_k_bb;
        $season_stat->whip = $original_whip;
        $season_stat->save();

        $total_stat = PitcherTotalStat::where('player_id', $original_gama_stat->player->id)->first();

        $total_stat->decrement('pitching');
        $total_stat->decrement('out', $original_gama_stat->out);
        $total_stat->decrement('damage', $original_gama_stat->damage);
        if ($original_gama_stat->starter) $total_stat->decrement('starter');
        if ($original_gama_stat->cg) $total_stat->decrement('cg');
        if ($original_gama_stat->shutout) $total_stat->decrement('shutout');
        if ($original_gama_stat->qs) $total_stat->decrement('qs');
        if ($original_gama_stat->hqs) $total_stat->decrement('hqs');
        if ($original_gama_stat->win) $total_stat->decrement('win');
        if ($original_gama_stat->lose) $total_stat->decrement('lose');
        if ($original_gama_stat->hold) $total_stat->decrement('hold');
        if ($original_gama_stat->save) $total_stat->decrement('save');
        $total_stat->decrement('strikeout', $original_gama_stat->strikeout);
        $total_stat->decrement('sum_bb', $original_gama_stat->sum_bb);
        $total_stat->decrement('bb', $original_gama_stat->bb);
        $total_stat->decrement('hb', $original_gama_stat->hb);
        $total_stat->decrement('wp', $original_gama_stat->wp);
        $total_stat->decrement('bork', $original_gama_stat->bork);
        $total_stat->decrement('batter', $original_gama_stat->batter);
        $total_stat->decrement('single', $original_gama_stat->single);
        $total_stat->decrement('home_run', $original_gama_stat->home_run);
        $total_stat->decrement('hit', $original_gama_stat->hit);

        $original_total_defense_rate = ($total_stat->out > 0) ? ($total_stat->damage * 27) / $total_stat->out : 999.99;
        $original_total_win_rate = ($total_stat->win + $total_stat->lose > 0) ? $total_stat->win / ($total_stat->win + $total_stat->lose) : 0;
        $original_total_qs_rate = ($total_stat->starter > 0) ? ($total_stat->qs + $total_stat->hqs) / $total_stat->starter : 0;
        $original_total_strikeout_rate = ($total_stat->out > 0) ? ($total_stat->strikeout * 27) / $total_stat->out : 27.000;
        $original_total_hit_rate = ($total_stat->batter - $total_stat->sum_bb > 0) ? $total_stat->hit / ($total_stat->batter - $total_stat->sum_bb) : 0;
        $original_total_k_bb = ($total_stat->bb > 0) ? $total_stat->strikeout / $total_stat->bb : 999.99;
        $original_total_whip = ($total_stat->out / 3 > 0) ? ($total_stat->bb + $total_stat->hit) / ($total_stat->out / 3) : 0;

        $total_stat->defense_rate = $original_total_defense_rate;
        $total_stat->win_rate = $original_total_win_rate;
        $total_stat->qs_rate = $original_total_qs_rate;
        $total_stat->strikeout_rate = $original_total_strikeout_rate;
        $total_stat->hit_rate = $original_total_hit_rate;
        $total_stat->k_bb = $original_total_k_bb;
        $total_stat->whip = $original_total_whip;
        $total_stat->save();

        $inning = $request->inning;
        $out = (floor($inning) * 3) + ($inning - floor($inning)) * 10;
        $sum_bb = $request->bb + $request->hb;
        $hit = $request->single + $request->home_run;
        $starter = $request->input('starter', 0);
        $cg = $request->input('cg', 0);
        $shutout = $request->input('shutout', 0);
        $qs = $request->input('qs', 0);
        $hqs = $request->input('hqs', 0);
        $win = $request->input('win', 0);
        $lose = $request->input('lose', 0);
        $hold = $request->input('hold', 0);
        $save = $request->input('save', 0);

        $season_stat->increment('pitching');
        $season_stat->increment('out', $out);
        $season_stat->increment('damage', $request->damage);
        if ($starter) $season_stat->increment('starter');
        if ($cg) $season_stat->increment('cg');
        if ($shutout) $season_stat->increment('shutout');
        if ($qs) $season_stat->increment('qs');
        if ($hqs) $season_stat->increment('hqs');
        if ($win) $season_stat->increment('win');
        if ($lose) $season_stat->increment('lose');
        if ($hold) $season_stat->increment('hold');
        if ($save) $season_stat->increment('save');
        $season_stat->increment('strikeout', $request->strikeout);
        $season_stat->increment('sum_bb', $sum_bb);
        $season_stat->increment('bb', $request->bb);
        $season_stat->increment('hb', $request->hb);
        $season_stat->increment('wp', $request->wp);
        $season_stat->increment('bork', $request->bork);
        $season_stat->increment('batter', $request->batter);
        $season_stat->increment('single', $request->single);
        $season_stat->increment('home_run', $request->home_run);
        $season_stat->increment('hit', $hit);

        $defense_rate = ($season_stat->out > 0) ? ($season_stat->damage * 27) / $season_stat->out : 999.99;
        $win_rate = ($season_stat->win + $season_stat->lose > 0) ? $season_stat->win / ($season_stat->win + $season_stat->lose) : 0;
        $qs_rate = ($season_stat->starter > 0) ? ($season_stat->qs + $season_stat->hqs) / $season_stat->starter : 0;
        $strikeout_rate = ($season_stat->out > 0) ? ($season_stat->strikeout * 27) / $season_stat->out : 27.000;
        $hit_rate = ($season_stat->batter - $season_stat->sum_bb > 0) ? $season_stat->hit / ($season_stat->batter - $season_stat->sum_bb) : 0;
        $k_bb = ($season_stat->bb > 0) ? $season_stat->strikeout / $season_stat->bb : 999.99;
        $whip = ($season_stat->out / 3 > 0) ? ($season_stat->bb + $season_stat->hit) / ($season_stat->out / 3) : 0;

        $season_stat->defense_rate = $defense_rate;
        $season_stat->win_rate = $win_rate;
        $season_stat->qs_rate = $qs_rate;
        $season_stat->strikeout_rate = $strikeout_rate;
        $season_stat->hit_rate = $hit_rate;
        $season_stat->k_bb = $k_bb;
        $season_stat->whip = $whip;
        $season_stat->save();

        $game_stat = $original_gama_stat->update([
            'appearance_order' => $request->appearance_order,
            'defense_rate' => $defense_rate,
            'out' => $out,
            'damage' => $request->damage,
            'batter' => $request->batter,
            'single' => $request->single,
            'home_run' => $request->home_run,
            'hit' => $hit,
            'strikeout' => $request->strikeout,
            'sum_bb' => $sum_bb,
            'bb' => $request->bb,
            'hb' => $request->hb,
            'wp' => $request->wp,
            'bork' => $request->bork,
            'starter' => $starter,
            'cg' => $cg,
            'shutout' => $shutout,
            'qs' => $qs,
            'hqs' => $hqs,
            'win' => $win,
            'lose' => $lose,
            'hold' => $hold,
            'save' => $save,
        ]);

        $total_stat->increment('pitching');
        $total_stat->increment('out', $out);
        $total_stat->increment('damage', $request->damage);
        if ($starter) $total_stat->increment('starter');
        if ($cg) $total_stat->increment('cg');
        if ($shutout) $total_stat->increment('shutout');
        if ($qs) $total_stat->increment('qs');
        if ($hqs) $total_stat->increment('hqs');
        if ($win) $total_stat->increment('win');
        if ($lose) $total_stat->increment('lose');
        if ($hold) $total_stat->increment('hold');
        if ($save) $total_stat->increment('save');
        $total_stat->increment('strikeout', $request->strikeout);
        $total_stat->increment('sum_bb', $sum_bb);
        $total_stat->increment('bb', $request->bb);
        $total_stat->increment('hb', $request->hb);
        $total_stat->increment('wp', $request->wp);
        $total_stat->increment('bork', $request->bork);
        $total_stat->increment('batter', $request->batter);
        $total_stat->increment('single', $request->single);
        $total_stat->increment('home_run', $request->home_run);
        $total_stat->increment('hit', $hit);

        $total_defense_rate = ($total_stat->out > 0) ? ($total_stat->damage * 27) / $total_stat->out : 999.99;
        $total_win_rate = ($total_stat->win + $total_stat->lose > 0) ? $total_stat->win / ($total_stat->win + $total_stat->lose) : 0;
        $total_qs_rate = ($total_stat->starter > 0) ? ($total_stat->qs + $total_stat->hqs) / $total_stat->starter : 0;
        $total_strikeout_rate = ($total_stat->out > 0) ? ($total_stat->strikeout * 27) / $total_stat->out : 27.000;
        $total_hit_rate = ($total_stat->batter - $total_stat->sum_bb > 0) ? $total_stat->hit / ($total_stat->batter - $total_stat->sum_bb) : 0;
        $total_k_bb = ($total_stat->bb > 0) ? $total_stat->strikeout / $total_stat->bb : 999.99;
        $total_whip = ($total_stat->out / 3 > 0) ? ($total_stat->bb + $total_stat->hit) / ($total_stat->out / 3) : 0;

        $total_stat->defense_rate = $total_defense_rate;
        $total_stat->win_rate = $total_win_rate;
        $total_stat->qs_rate = $total_qs_rate;
        $total_stat->strikeout_rate = $total_strikeout_rate;
        $total_stat->hit_rate = $total_hit_rate;
        $total_stat->k_bb = $total_k_bb;
        $total_stat->whip = $total_whip;
        $total_stat->save();

        return redirect()->route('games.show', $original_gama_stat->game_id)->with('success', '投手成績を更新しました。');
    }
}
