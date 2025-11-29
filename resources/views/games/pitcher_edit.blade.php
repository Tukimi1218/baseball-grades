@extends('layouts.app')

@section('content')
<div class="mx-auto">
    <h1>{{ $game_pitcher_stat->baseballTeam->name }} / {{ $game_pitcher_stat->player->name }}の成績編集</h1>

    <a class="hover:underline" href="{{ route('games.show', $game_pitcher_stat->game->id) }}"><戻る</a>
    <form action="{{ route('games.pitcher.update', $game_pitcher_stat->id) }}" method="POST" onsubmit="return confirm('更新を完了しますか？');" class="my-15">
        @csrf
        @method('PUT')
        <div class="mb-5">
            <p class="text-gray-700 font-medium">試合日: <span class="text-black">{{ $game_pitcher_stat->game->date }}</span></p>
            <p class="text-gray-700 font-medium">シリーズ: <span class="text-black">{{ $game_pitcher_stat->game->season->league->name }} / シリーズ{{ $game_pitcher_stat->game->season->year }}</span></p>
        </div>
        <div class="flex flex-wrap justify-center mt-10 mb-5">
            <div class="mb-4 me-4">
                <label for="appearance_order" class="text-gray-700 font-medium">登板順</label>
                <input type="number" name="appearance_order" id="appearance_order" value="{{ old('appearance_order', $game_pitcher_stat->appearance_order) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="1">
            </div>
            <div class="mb-4 me-4">
                <label for="inning" class="text-gray-700 font-medium">イニング数</label>
                <input type="number" name="inning" id="inning" value="{{ old('inning', floor($game_pitcher_stat->out / 3) + ($game_pitcher_stat->out % 3) * 0.1) }}" step="0.1" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                <small>1アウトは0.1 (例)5回2/3 = 5.2回</small>
            </div>
            <div class="mb-4 me-4">
                <label for="damage" class="text-gray-700 font-medium">失点</label>
                <input type="number" name="damage" id="damege" value="{{ old('damage', $game_pitcher_stat->damage) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="batter" class="text-gray-700 font-medium">打者</label>
                <input type="number" name="batter" id="batter" value="{{ old('batter', $game_pitcher_stat->batter) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="single" class="text-gray-700 font-medium">被本以外の安打</label>
                <input type="number" name="single" id="single" value="{{ old('single', $game_pitcher_stat->single) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="home_run" class="text-gray-700 font-medium">被本塁打</label>
                <input type="number" name="home_run" id="home_run" value="{{ old('home_run', $game_pitcher_stat->home_run) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="strikeout" class="text-gray-700 font-medium">奪三振</label>
                <input type="number" name="strikeout" id="strikeout" value="{{ old('strikeout', $game_pitcher_stat->strikeout) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="bb" class="text-gray-700 font-medium">四球</label>
                <input type="number" name="bb" id="bb" value="{{ old('bb', $game_pitcher_stat->bb) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="hb" class="text-gray-700 font-medium">死球</label>
                <input type="number" name="hb" id="hb" value="{{ old('hb', $game_pitcher_stat->hb) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="wp" class="text-gray-700 font-medium">暴投</label>
                <input type="number" name="wp" id="wp" value="{{ old('wp', $game_pitcher_stat->wp) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="bork" class="text-gray-700 font-medium">ボーク</label>
                <input type="number" name="bork" id="bork" value="{{ old('bork', $game_pitcher_stat->bork) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
        </div>
        <div class="">
            <div class="flex justify-center flex-wrap">
                <label for="starter" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="starter" id="starter" value="1" {{ $game_pitcher_stat->starter ? 'checked' : '' }} class="mr-1">
                    先発登板
                </label>
                <label for="cg" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="cg" id="cg" value="1" {{ $game_pitcher_stat->cg ? 'checked' : '' }} class="mr-1">
                    完投
                </label>
                <label for="shutout" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="shutout" id="shutout" value="1" {{ $game_pitcher_stat->shutout ? 'checked' : '' }} class="mr-1">
                    完封
                </label>
                <label for="qs" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="qs" id="qs" value="1" {{ $game_pitcher_stat->qs ? 'checked' : '' }} class="mr-1">
                    QS
                </label>
                <label for="hqs" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="hqs" id="hqs" value="1" {{ $game_pitcher_stat->hqs ? 'checked' : '' }} class="mr-1">
                    HQS
                </label>
                <label for="win" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="win" id="win" value="1" {{ $game_pitcher_stat->win ? 'checked' : '' }} class="mr-1">
                    勝
                </label>
                <label for="lose" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="lose" id="lose" value="1" {{ $game_pitcher_stat->lose ? 'checked' : '' }} class="mr-1">
                    負
                </label>
                <label for="hold" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="hold" id="hold" value="1" {{ $game_pitcher_stat->hold ? 'checked' : '' }} class="mr-1">
                    ホールド
                </label>
                <label for="save" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="save" id="save" value="1" {{ $game_pitcher_stat->save ? 'checked' : '' }} class="mr-1">
                    セーブ
                </label>
            </div>
            <div>
                <div class="my-10 text-center">
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded cursor-pointer hover:bg-green-600">成績を更新</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
