@extends('layouts.app')

@section('content')
    <div class="">
        <h1 class="font-mono mt-5 mb-10 ms-3">試合情報編集</h1>

        <div class="">
            <form action="{{ route('games.update', $game) }}" method="POST" class="flex justify-center">
                @csrf
                @method('PUT')

                <div>
                    <input type="hidden" name="season_id" value="{{ $game->season_id }}">

                    <div class="mb-4">
                        <label for="date" class="text-gray-700 font-medium mb-2 block">試合日</label>
                        <input type="date" name="date" id="date" value="{{ $game->date }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label for="game" class="mb-2 block text-gray-700 font-medium">試合数(総試合数)</label>
                        <input type="number" name="game" id="game" value="{{ $game->game }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="1">
                    </div>

                    <div class="mb-4">
                        <label for="url" class="block mb-2 text-gray-700 font-medium">動画URL</label>
                        <input type="text" name="url" id="url" value="{{ $game->url }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <input type="hidden" name="home_team_id" value="{{ $game->home_team_id }}">
                    <input type="hidden" name="away_team_id" value="{{ $game->away_team_id }}">

                    <div class="mb-4">
                        <label for="venue" class="block mb-2 text-gray-700 font-medium">球場名</label>
                        <input type="text" name="venue" id="venue" value="{{ $game->venue }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="my-10 flex justify-between items-center">
                        <a href="{{ route('games.show', $game->id) }}" class="text-gray-500 hover:underline">戻る</a>
                        <button type="submit" class="px-5 py-2 text-xl text-white bg-cyan-500 rounded-lg cursor-pointer hover:bg-cyan-600 transition-colors duration-1000">
                            更新
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="my-10 me-5 text-end">
            @if (!$game->is_finished)
                <form action="{{ route('games.destroy', $game) }}" method="POST"
                    onsubmit="return confirm('本当に削除しますか？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-800 cursor-pointer">
                        削除
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
