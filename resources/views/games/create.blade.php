@extends('layouts.app')

@section('content')
    <div class="">
        <h1 class="font-mono mt-5 mb-10 ms-3">試合作成</h1>

        <div class="">
            <form action="{{ route('games.store') }}" method="POST" class="flex justify-center">
                @csrf

                <div>
                    <div class="my-4">
                        <label for="season_id" class="block mb-2 text-gray-700 font-medium">シーズンを選択</label>
                        <select name="season_id" id="season_id" class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">シーズン選択</option>
                            @foreach ($seasons as $season)
                                <option value="{{ $season->id }}" {{ old('season_id') == $season->id ? 'selected' : '' }}>
                                    {{ $season->league->name }} / シーズン{{ $season->year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="date" class="text-gray-700 font-medium mb-2 block">試合日</label>
                        <input type="date" name="date" id="date" value="{{ old('date') }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label for="game" class="mb-2 block text-gray-700 font-medium">試合数(総試合数)</label>
                        <input type="number" name="game" id="game" value="{{ old('game') }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="1">
                    </div>

                    <div class="mb-4">
                        <label for="url" class="block mb-2 text-gray-700 font-medium">動画URL</label>
                        <input type="text" name="url" id="url" value="{{ old('url') }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="home_team_id" class="block mb-2 text-gray-700 font-medium">ホームチーム</label>
                        <select name="home_team_id" id="home_team_id" class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">ホームチーム選択</option>
                            @foreach ($teams as $team)
                                <option value="{{ $team->id }}" {{ old('home_team_id') == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="away_team_id" class="block mb-2 text-gray-700 font-medium">アウェイチーム</label>
                        <select name="away_team_id" id="away_team_id" class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">アウェイチーム選択</option>
                            @foreach ($teams as $team)
                                <option value="{{ $team->id }}" {{ old('away_team_id') == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="venue" class="block mb-2 text-gray-700 font-medium">球場名</label>
                        <input type="text" name="venue" id="venue" value="{{ old('venue') }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="my-10 text-center">
                        <button type="submit" class="px-5 py-2 text-xl text-white bg-cyan-500 rounded-lg cursor-pointer hover:bg-cyan-600 transition-colors duration-1000">
                            作成
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
