@extends('layouts.app')

@section('content')
    <div class="mx-auto w-full">

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-3 mb-5 rounded" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('games.index') }}" method="GET" class="mb-15 mt-10 ms-5">
            <div class="flex">
                <input type="number" name="game" value="{{ request('game') }}" 
                    class="mx-5 border border-gray-300 rounded-sm p-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="総試合数">

                <input type="text" name="player_name" value="{{ request('player_name') }}" 
                    class="mx-5 border border-gray-300 rounded-sm p-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="選手名">

                <select name="baseball_team_id" class="me-5 p-2 border border-gray-300 rounded-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">チームの選択</option>
                    @foreach ($baseball_teams as $baseball_team)
                        <option value="{{ $baseball_team->id }}" {{ request('baseball_team_id') == $baseball_team->id ? 'selected' : '' }}>
                            {{ $baseball_team->name }}
                        </option>
                    @endforeach
                </select>

                <select name="season_id" class="p-2 me-5 border border-gray-300 rounded-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">シーズンを選択</option>
                    @foreach ($seasons as $season)
                        <option value="{{ $season->id }}" {{ request('season_id') == $season->id ? 'selected' : '' }}>
                            {{ $season->league->name }} / シーズン{{ $season->year }}
                        </option>                    
                    @endforeach
                </select>
        
                <button class="mx-8 text-white bg-cyan-500 px-5 py-2 rounded-lg hover:bg-cyan-600 cursor-pointer transition-colors duration-300" type="submit">
                    検索
                </button>
            </div>
        </form>
        <div class="mx-auto bg-black mb-15">
            <hr class="text-orange-500 ring-2 my-5">
            @foreach ($games as $game)
                <a href="{{ route('games.show', $game->id) }}">
                    <div class="">
                        <div class="mb-3">
                            <div class="flex justify-between">
                                <div class="ms-5 text-white flex">
                                    <p class="me-5">第{{ $game->game }}回戦</p>
                                    <p>{{ $game->season->league->name }} - シーズン{{ $game->season->year }}</p>
                                </div>
                                <p class="me-5 text-white">{{ $game->venue }}</p>
                            </div>
                        </div>
                        <div class="flex justify-center items-center">
                            <div class="me-3 text-2xl font-mono font-bold text-white">{{ $game->homeTeam->name }}</div>

                            @if ($game->is_finished)
                                <div class="me-3 text-2xl text-white">{{ $game->home_score }} - {{ $game->away_score }}</div>
                            @else
                                <div class="me-3 text-xl text-white">{{ $game->date }}</div>
                            @endif
                            
                            <div class="me-3 text-2xl font-mono font-bold text-white">{{ $game->awayTeam->name }}</div>
                        </div>
                        <hr class="text-orange-500 ring-1 my-5">
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mx-20">
            {{ $games->links() }}
        </div>
    </div>
@endsection
