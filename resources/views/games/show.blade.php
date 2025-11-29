@extends('layouts.app')

@section('content')
<div class="mx-auto p-4 bg-black">
    <div class="text-white text-center mb-15">
        <h3>{{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }}</h3>
        <p>{{ $game->game }}試合目（総試合数） / {{ $game->date }}</p>
        @if ($game->is_finished)
            <p>{{ $game->home_score }} - {{ $game->away_score }}</p>
        @endif
        <p>視聴はこちら <a href="{{ $game->url }}" target="_blank">{{ $game->url }}</a></p>
    </div>
    <div class="text-end text-white mb-3">
        <a href="{{ route('games.edit', $game) }}">編集></a>
    </div>
    <hr class="text-gray-400 ring-1 mb-10">

    <div class="relative w-full">
        <div class="overflow-x-auto mb-5">
            <div class="flex justify-between items-center mb-5">
                <p class="text-white font-medium font-mono">{{ $game->awayTeam->name }}</p>
                @if (!$game->is_finished)
                    <a href="{{ route('games.fielder.create', ['game' => $game, 'baseball_team_id' => $game->away_team_id]) }}" 
                        class="bg-blue-500 text-white font-mono px-4 py-2 rounded hover:bg-blue-700 transition-colors duration-500">
                        {{ $game->awayTeam->name }}の野手成績を入力
                    </a>
                @endif
            </div>
            <table class="border border-gray-600 min-w-[1200px] mb-5">
                <thead class="bg-gray-700">
                    <tr class="text-gray-400">
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-0 bg-gray-700 min-w-[100px] z-10">位置</th>
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-[100px] bg-gray-700 min-w-[100px] z-10">打順</th>
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-[200px] bg-gray-700 min-w-[200px] z-10">選手</th>
                        <th class="px-3 py-2 border-e border-gray-600">打率</th>
                        <th class="px-3 py-2 border-e border-gray-600">打数</th>
                        <th class="px-3 py-2 border-e border-gray-600">安打</th>
                        <th class="px-3 py-2 border-e border-gray-600">打点</th>
                        <th class="px-3 py-2 border-e border-gray-600">HR</th>
                        <th class="px-3 py-2 border-e border-gray-600">三振</th>
                        <th class="px-3 py-2 border-e border-gray-600">四球</th>
                        <th class="px-3 py-2 border-e border-gray-600">死球</th>
                        <th class="px-3 py-2 border-e border-gray-600">犠打</th>
                        <th class="px-3 py-2 border-e border-gray-600">犠飛</th>
                        <th class="px-3 py-2 border-e border-gray-600">併殺打</th>
                        <th class="px-3 py-2 border-e border-gray-600">他out</th>
                        <th class="px-3 py-2 border-e border-gray-600">出塁率</th>
                        <th class="px-3 py-2 border-e border-gray-600">長打率</th>
                        <th class="px-3 py-2 border-e border-gray-600">OPS</th>
                        @if ($game->is_finished)
                        @else
                            <th class="px-3 py-2 border-e border-gray-600"></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($away_team_fielder_stats as $away_team_fielder_stat)
                        <tr class="text-end text-white border-b border-gray-500">
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-0 bg-gray-800 min-w-[100px] z-10 text-center">{{ $away_team_fielder_stat->player->position }}</td>
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-[100px] bg-gray-800 min-w-[100px] z-10 text-center">
                                {{ $away_team_fielder_stat->batting_order }}
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-[200px] bg-gray-800 min-w-[200px] text-center z-10">
                                <a href="{{ route('players.show', $away_team_fielder_stat->player->id) }}">{{ $away_team_fielder_stat->player->name }}</a>
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->batting_average }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->ab }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->hit }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->rbi }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->home_run }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->strikeout }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->bb + $away_team_fielder_stat->ibb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->hb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->sacrifice_hit }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->sacrifice_fly }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->double_play }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->other_out }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->obp }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->slugging_average }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_fielder_stat->ops }}</td>
                            @if ($game->is_finished)
                            @else
                                <td class="px-3 py-2 border-e border-gray-500"><a href="{{ route('games.fielder.edit', $away_team_fielder_stat->id) }}">編集</a></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mb-15 text-white">
            <p class="mb-3">本塁打</p>
            @foreach ($away_team_fielder_stats as $away_team_fielder_stat)
                @if (!$away_team_fielder_stat->home_run == 0)
                    @php
                        $away_season_id = $away_team_fielder_stat->game->season->id;
                        $away_fielder_season_stat = $away_team_fielder_stat->player->fielderSeasonStats->where('season_id', $away_season_id)->first();
                    @endphp
                    <div class="font-mono font-medium">
                        <p class="mb-2 text-lg">{{ $away_team_fielder_stat->player->name }} {{ $away_fielder_season_stat->home_run }}号</p>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="mb-5 overflow-x-auto">
            <div class="flex justify-between items-center mb-5">
                <p class="text-white font-medium font-mono">{{ $game->homeTeam->name }}</p>
                @if (!$game->is_finished)
                    <a href="{{ route('games.fielder.create', ['game' => $game, 'baseball_team_id' => $game->home_team_id]) }}" 
                        class="bg-blue-500 text-white font-mono px-4 py-2 rounded hover:bg-blue-700 transition-colors duration-500">
                        {{ $game->homeTeam->name }}の野手成績を入力
                    </a>
                @endif
            </div>
            <table class="border border-gray-600 min-w-[1200px] border-collapse separate table-fixed mb-5">
                <thead class="bg-gray-700">
                    <tr class="text-gray-400">
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-0 bg-gray-700 min-w-[100px] z-10">位置</th>
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-[100px] bg-gray-700 min-w-[100px] z-10">打順</th>
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-[200px] bg-gray-700 min-w-[200px] z-10">選手</th>
                        <th class="px-3 py-2 border-e border-gray-600">打率</th>
                        <th class="px-3 py-2 border-e border-gray-600">打数</th>
                        <th class="px-3 py-2 border-e border-gray-600">安打</th>
                        <th class="px-3 py-2 border-e border-gray-600">打点</th>
                        <th class="px-3 py-2 border-e border-gray-600">HR</th>
                        <th class="px-3 py-2 border-e border-gray-600">三振</th>
                        <th class="px-3 py-2 border-e border-gray-600">四球</th>
                        <th class="px-3 py-2 border-e border-gray-600">死球</th>
                        <th class="px-3 py-2 border-e border-gray-600">犠打</th>
                        <th class="px-3 py-2 border-e border-gray-600">犠飛</th>
                        <th class="px-3 py-2 border-e border-gray-600">併殺打</th>
                        <th class="px-3 py-2 border-e border-gray-600">他out</th>
                        <th class="px-3 py-2 border-e border-gray-600">出塁率</th>
                        <th class="px-3 py-2 border-e border-gray-600">長打率</th>
                        <th class="px-3 py-2 border-e border-gray-600">OPS</th>
                        @if ($game->is_finished)
                        @else
                            <th class="px-3 py-2 border-e border-gray-600"></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($home_team_fielder_stats as $home_team_fielder_stat)
                        <tr class="text-end text-white border-b border-gray-500">
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-0 bg-gray-800 min-w-[100px] z-10 text-center">{{ $home_team_fielder_stat->player->position }}</td>
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-[100px] bg-gray-800 min-w-[100px] z-10 text-center">
                                {{ $home_team_fielder_stat->batting_order }}
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-[200px] bg-gray-800 min-w-[200px] text-center z-10">
                                <a href="{{ route('players.show', $home_team_fielder_stat->player->id) }}">{{ $home_team_fielder_stat->player->name }}</a>
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->batting_average }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->ab }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->hit }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->rbi }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->home_run }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->strikeout }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->bb + $home_team_fielder_stat->ibb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->hb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->sacrifice_hit }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->sacrifice_fly }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->double_play }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->other_out }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->obp }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->slugging_average }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_fielder_stat->ops }}</td>
                            @if ($game->is_finished)
                            @else
                                <td class="px-3 py-2 border-e border-gray-500"><a href="{{ route('games.fielder.edit', $home_team_fielder_stat->id) }}">編集</a></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mb-15 text-white">
            <p class="mb-3">本塁打</p>
            @foreach ($home_team_fielder_stats as $home_team_fielder_stat)
                @if (!$home_team_fielder_stat->home_run == 0)
                    @php
                        $home_season_id = $home_team_fielder_stat->game->season->id;
                        $home_fielder_season_stat = $home_team_fielder_stat->player->fielderSeasonStats->where('season_id', $home_season_id)->first();
                    @endphp
                    <div class="font-mono font-medium">
                        <p class="mb-2 text-lg">{{ $home_team_fielder_stat->player->name }} {{ $home_fielder_season_stat->home_run }}号</p>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="mb-5 overflow-x-auto">
            <div class="flex justify-between items-center mb-5">
                <p class="text-white font-medium font-mono">{{ $game->awayTeam->name }}</p>
                @if (!$game->is_finished)
                    <a href="{{ route('games.pitcher.create', ['game' => $game, 'baseball_team_id' => $game->away_team_id]) }}" 
                        class="bg-green-500 text-white font-mono px-4 py-2 rounded hover:bg-green-700 transition-colors duration-500">
                        {{ $game->awayTeam->name }}の投手成績を入力
                    </a>
                @endif
            </div>
            <table class="border border-gray-600 min-w-[1200px] border-collapse separate table-fixed">
                <thead class="bg-gray-700">
                    <tr class="text-gray-400">
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-0 bg-gray-700 min-w-[100px] z-10"></th>
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-[100px] bg-gray-700 min-w-[200px] z-10">選手</th>
                        <th class="px-3 py-2 border-e border-gray-600">防御率</th>
                        <th class="px-3 py-2 border-e border-gray-600">投球回</th>
                        <th class="px-3 py-2 border-e border-gray-600">失点</th>
                        <th class="px-3 py-2 border-e border-gray-600">三振</th>
                        <th class="px-3 py-2 border-e border-gray-600">四球</th>
                        <th class="px-3 py-2 border-e border-gray-600">死球</th>
                        <th class="px-3 py-2 border-e border-gray-600">暴投</th>
                        <th class="px-3 py-2 border-e border-gray-600">ボーク</th>
                        <th class="px-3 py-2 border-e border-gray-600">打者</th>
                        <th class="px-3 py-2 border-e border-gray-600">被安</th>
                        <th class="px-3 py-2 border-e border-gray-600">被本</th>
                        @if ($game->is_finished)
                        @else
                            <th class="px-3 py-2 border-e border-gray-600"></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($away_team_pitcher_stats as $away_team_pitcher_stat)
                        <tr class="text-end text-white border-b border-gray-500">
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-0 bg-gray-800 min-w-[100px] z-10 text-center">
                                @php
                                    $marks = [];
                                    if ($away_team_pitcher_stat->win) $marks[] = '勝';
                                    if ($away_team_pitcher_stat->lose) $marks[] = '負';
                                    if ($away_team_pitcher_stat->hold) $marks[] = 'H';
                                    if ($away_team_pitcher_stat->save) $marks[] = 'S';
                                @endphp
                                {{ implode(' ', $marks) }}
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-[100px] bg-gray-800 min-w-[200px] z-10 text-center">
                                <a href="{{ route('players.show', $away_team_pitcher_stat->player->id) }}">{{ $away_team_pitcher_stat->player->name }}</a>
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->defense_rate }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ floor($away_team_pitcher_stat->out / 3) + ($away_team_pitcher_stat->out % 3) * 0.1 }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->damage }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->strikeout }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->bb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->hb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->wp }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->bork }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->batter }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->hit }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $away_team_pitcher_stat->home_run }}</td>
                            @if ($game->is_finished)
                            @else
                                <td class="px-3 py-2 border-e border-gray-500"><a href="{{ route('games.pitcher.edit', $away_team_pitcher_stat->id) }}">編集</a></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mb-10 overflow-x-auto">
            <div class="flex justify-between items-center mb-5">
                <p class="text-white font-medium font-mono">{{ $game->homeTeam->name }}</p>
                @if (!$game->is_finished)
                    <a href="{{ route('games.pitcher.create', ['game' => $game, 'baseball_team_id' => $game->home_team_id]) }}" 
                        class="bg-green-500 text-white font-mono px-4 py-2 rounded hover:bg-green-700 transition-colors duration-500">
                        {{ $game->homeTeam->name }}の投手成績を入力
                    </a>
                @endif
            </div>
            <table class="border border-gray-600 min-w-[1200px] border-collapse separate table-fixed">
                <thead class="bg-gray-700">
                    <tr class="text-gray-400">
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-0 bg-gray-700 min-w-[100px] z-10"></th>
                        <th class="px-3 py-2 border-e border-gray-600 sticky left-[100px] bg-gray-700 min-w-[200px] z-10">選手</th>
                        <th class="px-3 py-2 border-e border-gray-600">防御率</th>
                        <th class="px-3 py-2 border-e border-gray-600">投球回</th>
                        <th class="px-3 py-2 border-e border-gray-600">失点</th>
                        <th class="px-3 py-2 border-e border-gray-600">三振</th>
                        <th class="px-3 py-2 border-e border-gray-600">四球</th>
                        <th class="px-3 py-2 border-e border-gray-600">死球</th>
                        <th class="px-3 py-2 border-e border-gray-600">暴投</th>
                        <th class="px-3 py-2 border-e border-gray-600">ボーク</th>
                        <th class="px-3 py-2 border-e border-gray-600">打者</th>
                        <th class="px-3 py-2 border-e border-gray-600">被安</th>
                        <th class="px-3 py-2 border-e border-gray-600">被本</th>
                        @if ($game->is_finished)
                        @else
                            <th class="px-3 py-2 border-e border-gray-600"></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($home_team_pitcher_stats as $home_team_pitcher_stat)
                        <tr class="text-end text-white border-b border-gray-500">
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-0 bg-gray-800 min-w-[100px] z-10 text-center">
                                @php
                                    $marks = [];
                                    if ($home_team_pitcher_stat->win) $marks[] = '勝';
                                    if ($home_team_pitcher_stat->lose) $marks[] = '負';
                                    if ($home_team_pitcher_stat->hold) $marks[] = 'H';
                                    if ($home_team_pitcher_stat->save) $marks[] = 'S';
                                @endphp
                                {{ implode(' ', $marks) }}
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500 sticky left-[100px] bg-gray-800 min-w-[200px] z-10 text-center">
                                <a href="{{ route('players.show', $home_team_pitcher_stat->player->id) }}">{{ $home_team_pitcher_stat->player->name }}</a>
                            </td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->defense_rate }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ floor($home_team_pitcher_stat->out / 3) + ($home_team_pitcher_stat->out % 3) * 0.1 }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->damage }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->strikeout }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->bb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->hb }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->wp }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->bork }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->batter }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->hit }}</td>
                            <td class="px-3 py-2 border-e border-gray-500">{{ $home_team_pitcher_stat->home_run }}</td>
                            @if ($game->is_finished)
                            @else
                                <td class="px-3 py-2 border-e border-gray-500"><a href="{{ route('games.pitcher.edit', $home_team_pitcher_stat->id) }}">編集</a></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-center mb-10 mt-15">
        @if ($game->is_finished)
            <form action="{{ route('games.reset', $game) }}" method="POST" onsubmit="return confirm('試合をリセットしますか？');">
                @csrf
                <button type="submit" class="bg-orange-600 px-4 py-2 rounded hover:bg-orange-400">
                    試合リセット
                </button>
            </form>
        @else
            <form action="{{ route('games.finish', $game) }}" method="POST" onsubmit="return confirm('試合を完了しますか？');">
                @csrf
                <button type="submit" class="bg-orange-600 px-4 py-2 rounded hover:bg-orange-400">   
                    試合終了
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
