<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PitcherSeasonStat;
use App\Models\League;
use App\Models\Season;

class PitcherStatsController extends Controller
{
    public function index(Request $request) {
        $request->validate([
            'sort' => 'nullable|string',
        ]);

        $sortableColumns = [
            'defense_rate', 'pitching', 'starter', 'cg', 'shutout', 'qs', 'hqs', 'win', 
            'lose', 'hold', 'save', 'win_rate', 'out', 'hit', 'home_run', 'strikeout', 
            'strikeout_rate', 'bb', 'hb', 'wp', 'bork', 'damage', 'hit_rate', 
            'k_bb', 'qs_rate', 'whip',
        ];

        $columnLabels = [
            'defense_rate' => '防御率',
            'pitching' => '登板',
            'starter' => '先発',
            'cg' => '完投',
            'shutout' => '完封',
            'qs' => 'QS',
            'hqs' => 'HQS',
            'win' => '勝利',
            'lose' => '敗戦',
            'hold' => 'ホールド',
            'save' => 'セーブ',
            'win_rate' => '勝率',
            'out' => '投球回',
            'hit' => '被安打',
            'home_run' => '被本塁打',
            'strikeout' => '奪三振',
            'strikeout_rate' => '奪三振率',
            'bb' => '四球',
            'hb' => '死球',
            'wp' => '暴投',
            'bork' => 'ボーク',
            'damage' => '失点',
            'hit_rate' => '被打率',
            'k_bb' => 'K/BB',
            'qs_rate' => 'QS率',
            'whip' => 'WHIP',
        ];

        $sortColumn = in_array($request->sort, $sortableColumns) ? $request->sort : 'defense_rate';
        
        $misigan = League::where('name', 'ミシガンリーグ')->first(); 
        $seasons = $misigan->seasons()->orderBy('year', 'desc')->get();
        
        $select_season = $request->filled('season_id')
            ? $seasons->where('id', $request->season_id)->first()
            : $seasons->first();

        $requireQualified = [
            'defense_rate',
            'win_rate',
            'strikeout_rate',
            'hit_rate',
            'k_bb',
            'qs_rate',
        ];

        $ascendingSortColumns = ['defense_rate', 'hit_rate', 'whip'];

        $pitchers = PitcherSeasonStat::where('season_id', $select_season->id)
            ->when(in_array($sortColumn, $requireQualified), function ($query) {
                $query->where('qualifying', true);
            })
            ->with('player', 'baseballTeam')
            ->when(in_array($sortColumn, $ascendingSortColumns), function ($q) use ($sortColumn) {
                $q->orderBy($sortColumn, 'asc');
            }, function ($q) use ($sortColumn) {
                $q->orderByDesc($sortColumn);
            })
            ->get();

        return view('pitcher_stats.index', compact(
            'seasons', 
            'select_season', 
            'pitchers', 
            'sortColumn', 
            'sortableColumns', 
            'columnLabels',
        ));
    }
}
