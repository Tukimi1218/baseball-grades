@extends('layouts.app')

@section('content')
<div class="mx-auto ms-6">
    <h1 class="mt-5 mb-15">{{ \App\Models\BaseballTeam::find($baseball_team_id)->name }} の野手成績入力</h1>

    <form action="{{ route('games.fielder.store', ['game' => $game->id]) }}" method="POST" onsubmit="return confirm('入力を完了しますか？');">
        @csrf
        <div class="mb-5">
            <p class="text-gray-700 font-medium">試合日: <span class="text-black">{{ $game->date }}</span></p>
            <p class="text-gray-700 font-medium">シリーズ: <span class="text-black">{{ $game->season->league->name }} / シリーズ{{ $game->season->year }}</span></p>
        </div>
        <input type="hidden" name="baseball_team_id" value="{{ $baseball_team_id }}">

        <div class="flex justify-center">
            <div>
                <div class="mb-4">
                    <label for="player" class="block mb-2 text-gray-700 font-medium">選手</label>
                    <select name="player_id" id="player" class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                        @foreach($players as $player)
                            <option value="{{ $player->id }}" {{ old('player_id') == $player->id ? 'selected' : '' }}>
                                {{ $player->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="batting_order" class="block mb-2 text-gray-700 font-medium">打順</label>
                    <input type="number" name="batting_order" id="batting_order" step="0.1" value="{{ old('batting_order') }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="1">
                </div>  
                <div class="mb-4">
                    <label for="single" class="block mb-2 text-gray-700 font-medium">単打</label>
                    <input type="number" name="single" id="single" value="{{ old('single', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="double" class="block mb-2 text-gray-700 font-medium">二塁打</label>
                    <input type="number" name="double" id="double" value="{{ old('double', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="triple" class="block mb-2 text-gray-700 font-medium">三塁打</label>
                    <input type="number" name="triple" id="triple" value="{{ old('triple', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="home_run" class="block mb-2 text-gray-700 font-medium">本塁打</label>
                    <input type="number" name="home_run" id="home_run" value="{{ old('home_run', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="rbi" class="block mb-2 text-gray-700 font-medium">打点</label>
                    <input type="number" name="rbi" id="rbi" value="{{ old('rbi', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="strikeout" class="block mb-2 text-gray-700 font-medium">三振</label>
                    <input type="number" name="strikeout" id="strikeout" value="{{ old('strikeout') }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="bb" class="block mb-2 text-gray-700 font-medium">四球</label>
                    <input type="number" name="bb" id="bb" value="{{ old('bb') }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="hb" class="block mb-2 text-gray-700 font-medium">死球</label>
                    <input type="number" name="hb" id="hb" value="{{ old('hb', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="ibb" class="block mb-2 text-gray-700 font-medium">敬遠四球</label>
                    <input type="number" name="ibb" id="ibb" value="{{ old('ibb', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="sacrifice_hit" class="block mb-2 text-gray-700 font-medium">犠打</label>
                    <input type="number" name="sacrifice_hit" id="sacrifice_hit" value="{{ old('sacrifice_hit', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="sacrifice_fly" class="block mb-2 text-gray-700 font-medium">犠飛</label>
                    <input type="number" name="sacrifice_fly" id="sacrifice_fly" value="{{ old('sacrifice_fly', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="double_play" class="block mb-2 text-gray-700 font-medium">併殺打</label>
                    <input type="number" name="double_play" id="double_play" value="{{ old('double_play', 0) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="other_out" class="block mb-2 text-gray-700 font-medium">その他アウト</label>
                    <input type="number" name="other_out" id="other_out" value="{{ old('other_out') }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="my-10 flex justify-center">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">成績を保存</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
