@extends('layouts.app')

@section('content')
<div class="mx-auto">
    <h1>{{ \App\Models\BaseballTeam::find($baseball_team_id)->name }} の投手成績入力</h1>

    <form action="{{ route('games.pitcher.store', ['game' => $game->id]) }}" method="POST" onsubmit="return confirm('入力を完了しますか？');">
        @csrf
        <input type="hidden" name="baseball_team_id" value="{{ $baseball_team_id }}">

        <div class="flex flex-wrap justify-center mt-10 mb-5">
            
            <div class="mb-4 me-4">
                <label for="player" class="text-gray-700 font-medium">選手</label>
                <select name="player_id" id="player" class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                    @foreach($players as $player)
                        <option value="{{ $player->id }}" {{ old('player_id') == $player->id ? 'selected' : '' }}>
                            {{ $player->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4 me-4">
                <label for="appearance_order" class="text-gray-700 font-medium">登板順</label>
                <input type="number" name="appearance_order" id="appearance_order" value="{{ old('appearance_order') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="1">
            </div>
            <div class="mb-4 me-4">
                <label for="inning" class="text-gray-700 font-medium">イニング数</label>
                <input type="number" name="inning" id="inning" value="{{ old('out') }}" step="0.1" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                <small>1アウトは0.1 (例)5回2/3 = 5.2回</small>
            </div>
            <div class="mb-4 me-4">
                <label for="damage" class="text-gray-700 font-medium">失点</label>
                <input type="number" name="damage" id="damege" value="{{ old('damage') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="batter" class="text-gray-700 font-medium">打者</label>
                <input type="number" name="batter" id="batter" value="{{ old('batter') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="single" class="text-gray-700 font-medium">被本以外の安打</label>
                <input type="number" name="single" id="single" value="{{ old('single') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="home_run" class="text-gray-700 font-medium">被本塁打</label>
                <input type="number" name="home_run" id="home_run" value="{{ old('home_run') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="strikeout" class="text-gray-700 font-medium">奪三振</label>
                <input type="number" name="strikeout" id="strikeout" value="{{ old('strikeout') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="bb" class="text-gray-700 font-medium">四球</label>
                <input type="number" name="bb" id="bb" value="{{ old('bb') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="hb" class="text-gray-700 font-medium">死球</label>
                <input type="number" name="hb" id="hb" value="{{ old('hb') }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="wp" class="text-gray-700 font-medium">暴投</label>
                <input type="number" name="wp" id="wp" value="{{ old('wp', 0) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
            <div class="mb-4 me-4">
                <label for="bork" class="text-gray-700 font-medium">ボーク</label>
                <input type="number" name="bork" id="bork" value="{{ old('bork', 0) }}" 
                    class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
            </div>
        </div>
        <div class="">
            <div class="flex justify-center flex-wrap">
                <label for="starter" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="starter" id="starter" value="1" class="mr-1">
                    先発登板
                </label>
                <label for="cg" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="cg" id="cg" value="1" class="mr-1">
                    完投
                </label>
                <label for="shutout" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="shutout" id="shutout" value="1" class="mr-1">
                    完封
                </label>
                <label for="qs" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="qs" id="qs" value="1" class="mr-1">
                    QS
                </label>
                <label for="hqs" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="hqs" id="hqs" value="1" class="mr-1">
                    HQS
                </label>
                <label for="win" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="win" id="win" value="1" class="mr-1">
                    勝
                </label>
                <label for="lose" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="lose" id="lose" value="1" class="mr-1">
                    負
                </label>
                <label for="hold" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="hold" id="hold" value="1" class="mr-1">
                    ホールド
                </label>
                <label for="save" class="me-8 flex items-center text-gray-700 font-medium">
                    <input type="checkbox" name="save" id="save" value="1" class="mr-1">
                    セーブ
                </label>
            </div>
            <div>
                <div class="my-10 text-center">
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded cursor-pointer hover:bg-green-600">成績を保存</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
