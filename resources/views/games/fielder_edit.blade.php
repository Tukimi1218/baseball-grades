@extends('layouts.app')

@section('content')
<div class="mx-auto ms-6">
    <h1 class="mt-5">{{ $game_fielder_stat->baseballTeam->name }} / {{ $game_fielder_stat->player->name }}の成績編集</h1>

    <a class="hover:underline" href="{{ route('games.show', $game_fielder_stat->game->id) }}"><戻る</a>
    <form action="{{ route('games.fielder.update', $game_fielder_stat->id) }}" method="POST" onsubmit="return confirm('更新を完了しますか？');" class="my-15">
        @csrf
        @method('PUT')
        <div class="mb-5">
            <p class="text-gray-700 font-medium">試合日: <span class="text-black">{{ $game_fielder_stat->game->date }}</span></p>
            <p class="text-gray-700 font-medium">シリーズ: <span class="text-black">{{ $game_fielder_stat->game->season->league->name }} / シリーズ{{ $game_fielder_stat->game->season->year }}</span></p>
        </div>
        <div class="flex justify-center">
            <div>
                <div class="mb-4">
                    <label for="batting_order" class="block mb-2 text-gray-700 font-medium">打順</label>
                    <input type="number" name="batting_order" id="batting_order" value="{{ old('batting_order', $game_fielder_stat->batting_order) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                </div>
                <div class="mb-4">
                    <label for="single" class="block mb-2 text-gray-700 font-medium">単打</label>
                    <input type="number" name="single" id="single" value="{{ old('single', $game_fielder_stat->single) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                </div>
                <div class="mb-4">
                    <label for="double" class="block mb-2 text-gray-700 font-medium">二塁打</label>
                    <input type="number" name="double" id="double" value="{{ old('double', $game_fielder_stat->double) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                </div>
                <div class="mb-4">
                    <label for="triple" class="block mb-2 text-gray-700 font-medium">三塁打</label>
                    <input type="number" name="triple" id="triple" value="{{ old('triple', $game_fielder_stat->triple) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                </div>
                <div class="mb-4">
                    <label for="home_run" class="block mb-2 text-gray-700 font-medium">本塁打</label>
                    <input type="number" name="home_run" id="home_run" value="{{ old('home_run', $game_fielder_stat->home_run) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                </div>
                <div class="mb-4">
                    <label for="rbi" class="block mb-2 text-gray-700 font-medium">打点</label>
                    <input type="number" name="rbi" id="rbi" value="{{ old('rbi', $game_fielder_stat->rbi) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 w-auto" required>
                </div>
                <div class="mb-4">
                    <label for="strikeout" class="block mb-2 text-gray-700 font-medium">三振</label>
                    <input type="number" name="strikeout" id="strikeout" value="{{ old('strikeout', $game_fielder_stat->strikeout) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="bb" class="block mb-2 text-gray-700 font-medium">四球</label>
                    <input type="number" name="bb" id="bb" value="{{ old('bb', $game_fielder_stat->bb) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="hb" class="block mb-2 text-gray-700 font-medium">死球</label>
                    <input type="number" name="hb" id="hb" value="{{ old('hb', $game_fielder_stat->hb) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="ibb" class="block mb-2 text-gray-700 font-medium">敬遠四球</label>
                    <input type="number" name="ibb" id="ibb" value="{{ old('ibb', $game_fielder_stat->ibb) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="sacrifice_hit" class="block mb-2 text-gray-700 font-medium">犠打</label>
                    <input type="number" name="sacrifice_hit" id="sacrifice_hit" value="{{ old('sacrifice_hit', $game_fielder_stat->sacrifice_hit) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="sacrifice_fly" class="block mb-2 text-gray-700 font-medium">犠飛</label>
                    <input type="number" name="sacrifice_fly" id="sacrifice_fly" value="{{ old('sacrifice_fly', $game_fielder_stat->sacrifice_fly) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="double_play" class="block mb-2 text-gray-700 font-medium">併殺打</label>
                    <input type="number" name="double_play" id="double_play" value="{{ old('double_play', $game_fielder_stat->double_play) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label for="other_out" class="block mb-2 text-gray-700 font-medium">その他アウト</label>
                    <input type="number" name="other_out" id="other_out" value="{{ old('other_out', $game_fielder_stat->other_out) }}" 
                        class="p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="my-10 flex justify-center">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">成績を更新</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
