@extends('layouts.app')

@section('content')
    <p id="backBtn" class="text-gray-500 hover:underline cursor-pointer ms-6 w-fit">＜戻る</p>
    
    <!-- 成功メッセージ -->
    @if (session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <div class="bg-black p-5">
            <div class="flex xl:justify-center justify-between">
                <div class="xl:me-20">
                    <h1 class="mb-10 font-mono text-white font-medium">{{ $player->name }}</h1>
                    <div class="text-white flex items-center">
                        <p class="text-8xl me-10">{{ $player->number }}</p>
                        <p class="text-xl">{{ $player->player_type }}</p>
                    </div>
                </div>
                <div>
                    <img src="{{ asset('storage/' . $player->image) }}" alt="" style="width: 150px;">
                </div>
            </div>
        </div>

        <div class="mt-3 mb-15 flex justify-end">
            <a href="{{ route('players.edit', $player->id) }}" class="hover:text-blue-500">編集></a>
        </div>

        <div class="mb-10 border-y border-gray-300 overflow-hidden">
            <table class="w-full">
                <tbody>
                    <tr class="text-xl border-b border-gray-300">
                        <th class="bg-gray-100 px-4 py-3 w-1/3">年齢</th>
                        <td class="px-4 py-3">{{ $player->age }}</td>
                    </tr>
                    <tr class="text-xl border-b border-gray-300">
                        <th class="bg-gray-100 px-4 py-3 w-1/3">身長 / 体重</th>
                        <td class="px-4 py-3">{{ $player->height }}cm / {{ $player->weight }}kg</td>
                    </tr>
                    <tr class="text-xl border-b border-gray-300">
                        <th class="bg-gray-100 px-4 py-3 w-1/3">チーム</th>
                        <td class="px-4 py-3">
                            <a href="{{ route('baseball_teams.show', $player->baseballTeam->id) }}" class="hover:text-blue-500">
                                {{ $player->baseballTeam->name }}
                            </a>
                        </td>
                    </tr>
                    <tr class="text-xl border-b border-gray-300">
                        <th class="bg-gray-100 px-4 py-3 w-1/3">守備位置</th>
                        <td class="px-4 py-3">{{ $player->position }}</td>
                    </tr>
                    <tr class="text-xl border-b border-gray-300">
                        <th class="bg-gray-100 px-4 py-3 w-1/3">プロ通算年</th>
                        <td class="px-4 py-3">{{ $player->year }}年</td>
                    </tr>
                    <tr class="text-xl border-b border-gray-300">
                        <th class="bg-gray-100 px-4 py-3 w-1/3">経歴</th>
                        <td class="px-4 py-3">{{ $player->career }}</td>
                    </tr>
                    <tr class="text-xl border-b border-gray-300">
                        <th class="bg-gray-100 px-4 py-3 w-1/3">タイトル</th>
                        <td class="px-4 py-3">{{ $player->title }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mb-10">
            <p class="text-xl">{{ $player->note }}</p>
        </div>

        @if ($player->player_type == '野手')
            <div class="mb-10">
                <!-- <h3 class="text-xl font-bold mb-3 font-mono">今シーズン成績</h3> -->
                <div class="flex space-x-4 mb-4">
                    <button id="seasonTab" class="px-4 py-2 bg-black text-white rounded cursor-pointer">今シーズンの成績</button>
                    <button id="historyTab" class="px-4 py-2 text-black rounded cursor-pointer">年度別・通算成績</button>
                </div>
                <div id="seasonStats" class="border border-gray-300 rounded-lg overflow-hidden block">
                    <table class="w-full">
                        <thead class="bg-gray-300">
                            <tr class="">
                                <th class="px-3 py-2 border-e border-gray-100">打率</th>
                                <th class="px-3 py-2 border-e border-gray-100">試合</th>
                                <th class="px-3 py-2 border-e border-gray-100">打席</th>
                                <th class="px-3 py-2 border-e border-gray-100">打数</th>
                                <th class="px-3 py-2 border-e border-gray-100">安打</th>
                                <th class="px-3 py-2 border-e border-gray-100">単打</th>
                                <th class="px-3 py-2 border-e border-gray-100">二塁打</th>
                                <th class="px-3 py-2 border-e border-gray-100">三塁打</th>
                                <th class="px-3 py-2 border-e border-gray-100">本塁打</th>
                                <th class="px-3 py-2 border-e border-gray-100">塁打</th>
                                <th class="px-3 py-2 border-e border-gray-100">打点</th>
                                <th class="px-3 py-2">三振</th>
                            </tr>
                        </thead>
                        <tbody class="">
                            <tr class="text-end">
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->batting_average ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->game ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->plate ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->ab ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->hit ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->single ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->double ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->triple ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->home_run ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->total_base ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->rbi ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $current_stat->strikeout ?? '-' }}</td>
                            </tr>
                        </tbody>
                        <thead class="bg-gray-300">
                            <tr class="">
                                <th class="px-3 py-2 border-e border-gray-100">三振率</th>
                                <th class="px-3 py-2 border-e border-gray-100">四死球</th>
                                <th class="px-3 py-2 border-e border-gray-100">四球</th>
                                <th class="px-3 py-2 border-e border-gray-100">死球</th>
                                <th class="px-3 py-2 border-e border-gray-100">敬遠四球</th>
                                <th class="px-3 py-2 border-e border-gray-100">犠打</th>
                                <th class="px-3 py-2 border-e border-gray-100">犠飛</th>
                                <th class="px-3 py-2 border-e border-gray-100">併殺打</th>
                                <th class="px-3 py-2 border-e border-gray-100">その他アウト</th>
                                <th class="px-3 py-2 border-e border-gray-100">出塁率</th>
                                <th class="px-3 py-2 border-e border-gray-100">長打率</th>
                                <th class="px-3 py-2">OPS</th>
                            </tr>
                        </thead>
                        <tbody class="">
                            <tr class="text-end">
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->strikeout_rate ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->sum_bb ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->bb ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->hb ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->ibb ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->sacrifice_hit ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->sacrifice_fly ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->double_play ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->other_out ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->obp ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->slugging_average ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $current_stat->ops ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="historyStats" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-[1600px] text-sm border">
                            <thead class="bg-gray-200 text-center">
                                <tr>
                                    <th class="px-2 py-3 border">シーズン</th>
                                    <th class="px-2 py-3 border">チーム名</th>
                                    <th class="px-2 py-3 border">打率</th>
                                    <th class="px-2 py-3 border">試合</th>
                                    <th class="px-2 py-3 border">打席</th>
                                    <th class="px-2 py-3 border">打数</th>
                                    <th class="px-2 py-3 border">安打</th>
                                    <th class="px-2 py-3 border">二塁打</th>
                                    <th class="px-2 py-3 border">三塁打</th>
                                    <th class="px-2 py-3 border">本塁打</th>
                                    <th class="px-2 py-3 border">塁打</th>
                                    <th class="px-2 py-3 border">打点</th>
                                    <th class="px-2 py-3 border">三振</th>
                                    <th class="px-2 py-3 border">三振率</th>
                                    <th class="px-2 py-3 border">四死球</th>
                                    <th class="px-2 py-3 border">四球</th>
                                    <th class="px-2 py-3 border">死球</th>
                                    <th class="px-2 py-3 border">敬遠</th>
                                    <th class="px-2 py-3 border">犠打</th>
                                    <th class="px-2 py-3 border">犠飛</th>
                                    <th class="px-2 py-3 border">併殺</th>
                                    <th class="px-2 py-3 border">他アウト</th>
                                    <th class="px-2 py-3 border">出塁率</th>
                                    <th class="px-2 py-3 border">長打率</th>
                                    <th class="px-2 py-3 border">OPS</th>
                                </tr>
                            </thead>
                            <tbody class="text-right">
                                @foreach($season_stats as $stat)
                                    <tr>
                                        <td class="border px-2 py-1 text-center">{{ $stat->season->year }}</td>
                                        <td class="border border-black px-2 py-1 text-blue-600 text-center">
                                            <a href="{{ route('baseball_teams.show', $stat->baseball_team_id) }}">
                                                {{ $stat->baseballTeam->name }}
                                            </a>
                                        </td>
                                        <td class="border px-2 py-1">{{ $stat->batting_average }}</td>
                                        <td class="border px-2 py-1">{{ $stat->game }}</td>
                                        <td class="border px-2 py-1">{{ $stat->plate }}</td>
                                        <td class="border px-2 py-1">{{ $stat->ab }}</td>
                                        <td class="border px-2 py-1">{{ $stat->hit }}</td>
                                        <td class="border px-2 py-1">{{ $stat->double }}</td>
                                        <td class="border px-2 py-1">{{ $stat->triple }}</td>
                                        <td class="border px-2 py-1">{{ $stat->home_run }}</td>
                                        <td class="border px-2 py-1">{{ $stat->total_base }}</td>
                                        <td class="border px-2 py-1">{{ $stat->rbi }}</td>
                                        <td class="border px-2 py-1">{{ $stat->strikeout }}</td>
                                        <td class="border px-2 py-1">{{ $stat->strikeout_rate }}</td>
                                        <td class="border px-2 py-1">{{ $stat->sum_bb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->bb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->hb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->ibb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->sacrifice_hit }}</td>
                                        <td class="border px-2 py-1">{{ $stat->sacrifice_fly }}</td>
                                        <td class="border px-2 py-1">{{ $stat->double_play }}</td>
                                        <td class="border px-2 py-1">{{ $stat->other_out }}</td>
                                        <td class="border px-2 py-1">{{ $stat->obp }}</td>
                                        <td class="border px-2 py-1">{{ $stat->slugging_average }}</td>
                                        <td class="border px-2 py-1">{{ $stat->ops }}</td>
                                    </tr>
                                @endforeach

                                {{-- 通算成績 --}}
                                <tr class="bg-gray-100 font-bold">
                                    <td class="border px-2 py-1 text-center" colspan="2">通算成績</td>
                                    <td class="border px-2 py-1">{{ $total_stat->batting_average }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->game }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->plate }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->ab }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->hit }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->double }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->triple }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->home_run }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->total_base }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->rbi }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->strikeout }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->strikeout_rate }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->sum_bb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->bb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->hb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->ibb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->sacrifice_hit }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->sacrifice_fly }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->double_play }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->other_out }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->obp }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->slugging_average }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->ops }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-30 ms-5 flex gap-10">
                <form action="{{ route('players.fielder.qualifying', $current_stat->id) }}" method="POST" onsubmit="return confirm('更新しますか？');">
                    @csrf
                    @method('PATCH')

                    @if ($current_stat->qualifying)
                        <input type="hidden" name="qualifying" value="1">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">規定未到達</button>
                        </div>
                    @else
                        <input type="hidden" name="qualifying" value="0">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">規定到達</button>
                        </div>
                    @endif
                </form>
                <form action="{{ route('players.retirement', $player->id) }}" method="POST" onsubmit="return confirm('更新しますか？');">
                    @csrf
                    @method('PATCH')

                    @if ($player->retirement)
                        <input type="hidden" name="retirement" value="1">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">引退解除</button>
                        </div>
                    @else
                        <input type="hidden" name="retirement" value="0">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">引退</button>
                        </div>
                    @endif
                </form>
            </div>
        @elseif ($player->player_type == '投手')
            <div class="mb-10">
                <div class="flex space-x-4 mb-4">
                    <button id="seasonTab" class="px-4 py-2 bg-black text-white rounded cursor-pointer">今シーズンの成績</button>
                    <button id="historyTab" class="px-4 py-2 text-black rounded cursor-pointer">年度別・通算成績</button>
                </div>
                <div id="seasonStats" class="border border-gray-300 rounded-lg overflow-hidden block">
                    <table class="w-full">
                        <thead class="bg-gray-300">
                            <tr class="">
                                <th class="px-3 py-2 border-e border-gray-100">防御率</th>
                                <th class="px-3 py-2 border-e border-gray-100">登板</th>
                                <th class="px-3 py-2 border-e border-gray-100">先発</th>
                                <th class="px-3 py-2 border-e border-gray-100">完投</th>
                                <th class="px-3 py-2 border-e border-gray-100">完封</th>
                                <th class="px-3 py-2 border-e border-gray-100">QS</th>
                                <th class="px-3 py-2 border-e border-gray-100">HQS</th>
                                <th class="px-3 py-2 border-e border-gray-100">QS率</th>
                                <th class="px-3 py-2 border-e border-gray-100">勝利</th>
                                <th class="px-3 py-2 border-e border-gray-100">敗戦</th>
                                <th class="px-3 py-2 border-e border-gray-100">ホールド</th>
                                <th class="px-3 py-2 border-e border-gray-100">セーブ</th>
                                <th class="px-3 py-2 border-e border-gray-100">勝率</th>
                                <th class="px-3 py-2">投球回</th>
                            </tr>
                        </thead>
                        <tbody class="">
                            <tr class="text-end">
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->defense_rate ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->pitching ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->starter ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->cg ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->shutout ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->qs ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->hqs ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->qs_rate ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->win ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->lose ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->hold ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->save ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->win_rate ?? '-' }}</td>
                                <td class="px-3 py-2">{{ floor($current_stat->out / 3) + ($current_stat->out % 3) * 0.1 ?? '-' }}</td>
                            </tr>
                        </tbody>
                        <thead class="bg-gray-300">
                            <tr class="">
                                <th class="px-3 py-2 border-e border-gray-100">失点</th>
                                <th class="px-3 py-2 border-e border-gray-100">打者</th>
                                <th class="px-3 py-2 border-e border-gray-100">被安打</th>
                                <th class="px-3 py-2 border-e border-gray-100">被本以外</th>
                                <th class="px-3 py-2 border-e border-gray-100">被本塁打</th>
                                <th class="px-3 py-2 border-e border-gray-100">奪三振</th>
                                <th class="px-3 py-2 border-e border-gray-100">奪三振率</th>
                                <th class="px-3 py-2 border-e border-gray-100">与四球</th>
                                <th class="px-3 py-2 border-e border-gray-100">与死球</th>
                                <th class="px-3 py-2 border-e border-gray-100">暴投</th>
                                <th class="px-3 py-2 border-e border-gray-100">ボーク</th>
                                <th class="px-3 py-2 border-e border-gray-100">被打率</th>
                                <th class="px-3 py-2 border-e border-gray-100">K/BB</th>
                                <th class="px-3 py-2">WHIP</th>
                            </tr>
                        </thead>
                        <tbody class="">
                            <tr class="text-end">
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->damage ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->batter ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->hit ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->single ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->home_run ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->strikeout ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->strikeout_rate ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->bb ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->hb ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->wp ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->bork ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->hit_rate ?? '-' }}</td>
                                <td class="px-3 py-2 border-e border-gray-300">{{ $current_stat->k_bb ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $current_stat->whip ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="historyStats" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-[1800px] text-sm border">
                            <thead class="bg-gray-200 text-center">
                                <tr>
                                    <th class="px-2 py-3 border">シーズン</th>
                                    <th class="px-2 py-3 border">チーム名</th>
                                    <th class="px-2 py-3 border">防御率</th>
                                    <th class="px-2 py-3 border">登板</th>
                                    <th class="px-2 py-3 border">先発</th>
                                    <th class="px-2 py-3 border">完投</th>
                                    <th class="px-2 py-3 border">完封</th>
                                    <th class="px-2 py-3 border">QS</th>
                                    <th class="px-2 py-3 border">HQS</th>
                                    <th class="px-2 py-3 border">QS率</th>
                                    <th class="px-2 py-3 border">勝利</th>
                                    <th class="px-2 py-3 border">敗戦</th>
                                    <th class="px-2 py-3 border">ホールド</th>
                                    <th class="px-2 py-3 border">セーブ</th>
                                    <th class="px-2 py-3 border">勝率</th>
                                    <th class="px-2 py-3 border">投球回</th>
                                    <th class="px-2 py-3 border">打者</th>
                                    <th class="px-2 py-3 border">被安打</th>
                                    <th class="px-2 py-3 border">被本塁打</th>
                                    <th class="px-2 py-3 border">奪三振</th>
                                    <th class="px-2 py-3 border">奪三振率</th>
                                    <th class="px-2 py-3 border">与四死球</th>
                                    <th class="px-2 py-3 border">与四球</th>
                                    <th class="px-2 py-3 border">与死球</th>
                                    <th class="px-2 py-3 border">暴投</th>
                                    <th class="px-2 py-3 border">ボーク</th>
                                    <th class="px-2 py-3 border">失点</th>
                                    <th class="px-2 py-3 border">被打率</th>
                                    <th class="px-2 py-3 border">K/BB</th>
                                    <th class="px-2 py-3 border">WHIP</th>
                                </tr>
                            </thead>
                            <tbody class="text-right">
                                @foreach($season_stats as $stat)
                                    <tr>
                                        <td class="border px-2 py-1 text-center">{{ $stat->season->year }}</td>
                                        <td class="border border-black px-2 py-1 text-blue-600 text-center">
                                            <a href="{{ route('baseball_teams.show', $stat->baseball_team_id) }}">
                                                {{ $stat->baseballTeam->name }}
                                            </a>
                                        </td>
                                        <td class="border px-2 py-1">{{ $stat->defense_rate }}</td>
                                        <td class="border px-2 py-1">{{ $stat->pitching }}</td>
                                        <td class="border px-2 py-1">{{ $stat->starter }}</td>
                                        <td class="border px-2 py-1">{{ $stat->cg }}</td>
                                        <td class="border px-2 py-1">{{ $stat->shutout }}</td>
                                        <td class="border px-2 py-1">{{ $stat->qs }}</td>
                                        <td class="border px-2 py-1">{{ $stat->hqs }}</td>
                                        <td class="border px-2 py-1">{{ $stat->qs_rate }}</td>
                                        <td class="border px-2 py-1">{{ $stat->win }}</td>
                                        <td class="border px-2 py-1">{{ $stat->lose }}</td>
                                        <td class="border px-2 py-1">{{ $stat->hold }}</td>
                                        <td class="border px-2 py-1">{{ $stat->save }}</td>
                                        <td class="border px-2 py-1">{{ $stat->win_rate }}</td>
                                        <td class="border px-2 py-1">{{ floor($stat->out / 3) + ($stat->out % 3) * 0.1 }}</td>
                                        <td class="border px-2 py-1">{{ $stat->batter }}</td>
                                        <td class="border px-2 py-1">{{ $stat->hit }}</td>
                                        <td class="border px-2 py-1">{{ $stat->home_run }}</td>
                                        <td class="border px-2 py-1">{{ $stat->strikeout }}</td>
                                        <td class="border px-2 py-1">{{ $stat->strikeout_rate }}</td>
                                        <td class="border px-2 py-1">{{ $stat->sum_bb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->bb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->hb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->wp }}</td>
                                        <td class="border px-2 py-1">{{ $stat->bork }}</td>
                                        <td class="border px-2 py-1">{{ $stat->damage }}</td>
                                        <td class="border px-2 py-1">{{ $stat->hit_rate }}</td>
                                        <td class="border px-2 py-1">{{ $stat->k_bb }}</td>
                                        <td class="border px-2 py-1">{{ $stat->whip }}</td>
                                    </tr>
                                @endforeach

                                {{-- 通算成績 --}}
                                <tr class="bg-gray-100 font-bold">
                                    <td class="border px-2 py-1 text-center" colspan="2">通算成績</td>
                                    <td class="border px-2 py-1">{{ $total_stat->defense_rate }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->pitching }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->starter }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->cg }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->shutout }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->qs }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->hqs }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->qs_rate }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->win }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->lose }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->hold }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->save }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->win_rate }}</td>
                                    <td class="border px-2 py-1">{{ floor($stat->out / 3) + ($stat->out % 3) * 0.1 }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->batter }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->hit }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->home_run }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->strikeout }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->strikeout_rate }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->sum_bb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->bb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->hb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->wp }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->bork }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->damage }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->hit_rate }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->k_bb }}</td>
                                    <td class="border px-2 py-1">{{ $total_stat->whip }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-30 ms-5 flex gap-10">
                <form action="{{ route('players.pitcher.qualifying', $current_stat->id) }}" method="POST" onsubmit="return confirm('更新しますか？');">
                    @csrf
                    @method('PATCH')

                    @if ($current_stat->qualifying)
                        <input type="hidden" name="qualifying" value="1">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">規定未到達</button>
                        </div>
                    @else
                        <input type="hidden" name="qualifying" value="0">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">規定到達</button>
                        </div>
                    @endif
                </form>
                <form action="{{ route('players.retirement', $player->id) }}" method="POST" onsubmit="return confirm('更新しますか？');">
                    @csrf
                    @method('PATCH')

                    @if ($player->retirement)
                        <input type="hidden" name="retirement" value="1">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">引退解除</button>
                        </div>
                    @else
                        <input type="hidden" name="retirement" value="0">
                        <div class="">
                            <button type="submit" class="bg-red-400 px-4 py-2 rounded cursor-pointer hover:bg-red-500">引退</button>
                        </div>
                    @endif
                </form>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let backBtn = document.getElementById('backBtn');
            const seasonTab = document.getElementById('seasonTab');
            const historyTab = document.getElementById('historyTab');
            const seasonStats = document.getElementById('seasonStats');
            const historyStats = document.getElementById('historyStats');

            backBtn.addEventListener("click", function () {
                history.back();
            });

            seasonTab.addEventListener("click", function () {
                seasonStats.classList.remove('hidden');
                seasonStats.classList.add('block');
                historyStats.classList.add('hidden');
                seasonTab.classList.add('bg-black', 'text-white');
                historyTab.classList.remove('bg-black', 'text-white');
            });

            historyTab.addEventListener("click", function () {
                historyStats.classList.remove('hidden');
                historyStats.classList.add('block');
                seasonStats.classList.add('hidden');
                historyTab.classList.add('bg-black', 'text-white');
                seasonTab.classList.remove('bg-black', 'text-white');
            });
        });
    </script>
@endsection
