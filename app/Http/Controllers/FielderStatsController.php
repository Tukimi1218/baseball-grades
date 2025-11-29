<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FielderSeasonStat;
use App\Models\FielderTotalStat;
use App\Models\Player;
use App\Models\League;
use App\Models\Season;

class FielderStatsController extends Controller
{
    public function index(Request $request) {
        $request->validate([
            'sort' => 'nullable|string',
        ]);

        $sortableColumns = [
            'batting_average', 'game', 'plate', 'ab', 'hit', 'single', 'double', 'triple', 
            'home_run', 'total_base', 'rbi', 'strikeout', 'strikeout_rate', 
            'sum_bb', 'bb', 'hb', 'ibb', 'sacrifice_hit', 'sacrifice_fly', 
            'double_play', 'other_out', 'obp', 'slugging_average', 'ops',
        ];

        $columnLabels = [
            'batting_average' => '打率',
            'game' => '試合',
            'plate' => '打席',
            'ab' => '打数',
            'hit' => '安打',
            'single' => '単打',
            'double' => '二塁打',
            'triple' => '三塁打',
            'home_run' => '本塁打',
            'total_base' => '塁打',
            'rbi' => '打点',
            'strikeout' => '三振',
            'strikeout_rate' => '三振率',
            'sum_bb' => '四死球数',
            'bb' => '四球',
            'hb' => '死球',
            'ibb' => '敬遠',
            'sacrifice_hit' => '犠打',
            'sacrifice_fly' => '犠飛',
            'double_play' => '併殺打',
            'other_out' => 'その他アウト',
            'obp' => '出塁率',
            'slugging_average' => '長打率',
            'ops' => 'OPS',
        ];

        $sortColumn = in_array($request->sort, $sortableColumns) ? $request->sort : 'batting_average';
        
        $misigan = League::where('name', 'ミシガンリーグ')->first(); 
        $seasons = $misigan->seasons()->orderBy('year', 'desc')->get();
        
        $select_season = $request->filled('season_id')
            ? $seasons->where('id', $request->season_id)->first()
            : $seasons->first();

        $requireQualified = [
            'batting_average',
            'strikeout_rate',
            'obp',
            'slugging_average',
            'ops',
        ];

        $fielders = FielderSeasonStat::where('season_id', $select_season->id)
            ->when(in_array($sortColumn, $requireQualified), function ($query) {
                $query->where('qualifying', true);
            })
            ->with('player', 'baseballTeam')
            ->orderByDesc($sortColumn)
            ->get();

        return view('fielder_stats.index', compact(
            'seasons', 
            'select_season', 
            'fielders', 
            'sortColumn', 
            'sortableColumns', 
            'columnLabels',
        ));
    }
}
