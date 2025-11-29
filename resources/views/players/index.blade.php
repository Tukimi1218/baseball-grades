@extends('layouts.app')

@section('content')
    <p id="backBtn" class="text-gray-500 hover:underline cursor-pointer ms-6 w-fit">＜戻る</p>
    <div class="mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <div class="flex justify-between items-center mt-5 mb-8 ms-3 ">
            <h1 class="font-mono">選手一覧</h1>
            <a href="{{ route('players.create') }}" class="hover:font-bold">+選手を追加</a>
        </div>
            

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-5">
            <form action="{{ route('players.index') }}" method="GET" class="flex items-center">
                <div class="me-3">
                    <input type="text" name="search" class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        placeholder="選手名" value="{{ request('search') }}">
                </div>

                <div class="me-3">
                    <select name="baseball_team_id" class="w-48 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:ring-2">
                        <option value="">所属チーム</option>
                        @foreach ($baseball_teams as $baseball_team)
                            <option value="{{ $baseball_team->id }}" {{ request('baseball_team_id') == $baseball_team->id ? 'selected' : '' }}>
                                {{ $baseball_team->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mx-8">
                    <button type="submit" class="bg-cyan-500 text-white rounded-lg px-5 py-2 cursor-pointer hover:bg-cyan-600 transition-colors duration-300">
                        検索
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-15 mb-20">
            <hr class="text-gray-400 my-5">
            
            <!-- 1024px以上の時は grid レイアウトで 2列表示 -->
            <div class="hidden lg:grid lg:grid-cols-2 lg:gap-5">
                @foreach ($players as $player)
                    <div class="flex p-4">
                        <div class="ms-5 flex-shrink-0">
                            <a href="{{ route('players.show', $player->id) }}">
                                <img src="{{ asset('storage/' . $player->image) }}" alt="選手の宣材写真" class="" style="width: 120px;">
                            </a>
                        </div>
                        <div class="w-full me-3 flex justify-between hover:bg-gray-400 transition-colors duration-1000">
                            <a href="{{ route('players.show', $player->id) }}">
                                <div class="flex h-full">
                                    <!-- 背番号を強調 -->
                                    <div class="me-10 flex items-end">
                                        <div class="text-6xl bg-black text-white px-2">{{ $player->number }}</div> 
                                    </div>
                                    <div class="me-10">
                                        <h1 class="font-mono mb-3">{{ $player->name }}</h1>
                                        <p class="me-3">{{ $player->age }}歳</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- 1024px以下の時は flex で1人ずつ表示 -->
            <div class="lg:hidden">
                @foreach ($players as $player)
                    <div class="mb-5 flex">
                        <div class="ms-5">
                            <a href="{{ route('players.show', $player->id) }}">
                                <img src="{{ asset('storage/' . $player->image) }}" alt="選手の宣材写真" class="" style="width: 120px;">
                            </a>
                        </div>
                        <div class="w-full me-3 flex justify-between hover:bg-gray-400 transition-colors duration-1000">
                            <a href="{{ route('players.show', $player->id) }}">
                                <div class="flex h-full">
                                    <div class="me-10 flex items-end">
                                        <div class="text-6xl bg-black text-white px-2">{{ $player->number }}</div> 
                                    </div>
                                    <div class="w-40 flex-none hidden md:block"></div>
                                    <div class="me-10">
                                        <h1 class="font-mono">{{ $player->name }}</h1>
                                        <p class="me-3">{{ $player->age }}歳</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <hr class="text-gray-400 mb-5">
                @endforeach
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let backBtn = document.getElementById('backBtn');

            backBtn.addEventListener("click", function () {
                history.back();
            });
        });
    </script>
@endsection
