@extends('layouts.app')

@section('content')
    <div>
        <h1 class="ms-3 font-mono mt-5 mb-10">今シーズン順位表</h1>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('team_season_stats.index') }}" class="mb-4 flex flex-wrap items-center gap-4">
            {{-- シーズンセレクト --}}
            <div>
                <label for="season_id" class="font-semibold mr-1">シーズン:</label>
                <select name="season_id" id="season_id" onchange="this.form.submit()" class="border rounded px-2 py-1">
                    @foreach($seasons as $season)
                        <option value="{{ $season->id }}" {{ $select_season->id == $season->id ? 'selected' : '' }}>
                            {{ $season->year }}年
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="ms-5 px-4 py-2 rounded bg-green-600 cursor-pointer hover:bg-green-400">順位表を取得</button>
            </div>
        </form>

        <table class="w-full table-auto border border-slate-500">
            <thead class="bg-gray-300">
                <tr>
                    <th class="text-xl border border-slate-500">順位</th>
                    <th class="text-xl border border-slate-500">チーム</th>
                    <th class="text-xl border border-slate-500">試合</th>
                    <th class="text-xl border border-slate-500">勝</th>
                    <th class="text-xl border border-slate-500">敗</th>
                    <th class="text-xl border border-slate-500">勝率</th>
                    <th class="text-xl border border-slate-500">差</th>
                    <th class="text-xl border border-slate-500">得点</th>
                    <th class="text-xl border border-slate-500">失点</th>
                    <th class="text-xl border border-slate-500">本塁打</th>
                    <th class="text-xl border border-slate-500">打率</th>
                    <th class="text-xl border border-slate-500">防御率</th>
                    <th class="text-xl border border-slate-500">OPS</th>
                    <th class="text-xl border border-slate-500">出塁率</th>
                    <th class="text-xl border border-slate-500">長打率</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($team_season_stats as $team_season_stat)
                    <tr class="text-end border-b border-slate-400">
                        <td class="text-center border-e border-slate-400">{{ $team_season_stat->rank }}</td>
                        <td class="text-center border-e border-slate-400">{{ $team_season_stat->baseballTeam->name }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->game }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->win }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->lose }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->win_rate }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->lead }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->score }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->damage }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->home_run }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->batting_average }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->defense_rate }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->ops }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->obp }}</td>
                        <td class="border-e border-slate-400">{{ $team_season_stat->slugging_average }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
