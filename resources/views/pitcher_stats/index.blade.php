@extends('layouts.app')

@section('content')
    <div class="overflow-x-auto">
        <h2 class="text-xl font-bold mb-2">
            {{ $select_season->year }}年 - 野手成績（{{ $columnLabels[$sortColumn] }}）
        </h2>

        <form method="GET" action="{{ route('pitcher_stats.index') }}" class="mb-4 flex flex-wrap items-center gap-4">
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
            </div>

            {{-- ソートカラム保持（現在のソート条件を引き継ぐ） --}}
            <input type="hidden" name="sort" value="{{ $sortColumn }}">
        </form>

        <table class="table-auto w-[1800px] text-sm border">
            <thead class="bg-gray-200">
                <tr class="">
                    <th class="px-2 py-3">順位</th>
                    <th class="px-2 py-3">選手名</th>
                    <th class="px-2 py-3">チーム</th>
                    @foreach ($sortableColumns as $col)
                        <th class="px-2 py-3 {{ $sortColumn === $col ? 'bg-yellow-200 font-bold' : '' }}">
                            <a href="{{ route('pitcher_stats.index', [
                                'season_id' => $select_season->id,
                                'sort' => $col,
                            ]) }}" class="hover:underline">
                                {{ $columnLabels[$col] ?? $col }}
                            </a>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($pitchers as $i => $stat)
                    <tr class="border-b border-t border-gray-400 text-center">
                        <td class="px-2 py-1 border-e border-gray-400">{{ $i + 1 }}</td>
                        <td class="px-2 py-1 border-e border-gray-400"><a href="{{ route('players.show', $stat->player->id) }}">{{ $stat->player->name }}</a></td>
                        <td class="px-2 py-1 border-e border-gray-400">{{ $stat->baseballTeam->name }}</td>
                        @foreach ($sortableColumns as $col)
                            <td class="px-2 py-1 text-end border-e border-gray-400 {{ $sortColumn === $col ? 'bg-yellow-100 font-bold' : '' }}">
                                @if ($col === 'out')
                                    @php
                                        $outs = $stat->out;
                                        $innings = floor($outs / 3) + floor($outs % 3) * 0.1;
                                        echo $innings;
                                    @endphp
                                @elseif (is_numeric($stat->$col))
                                    {{ $stat->$col }}
                                @else
                                    {{ is_numeric($stat->$col) ? $stat->$col : $stat->$col }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
