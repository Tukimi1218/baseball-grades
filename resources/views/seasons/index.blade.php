@extends('layouts.app')

@section('content')
    <div>
        <p id="backBtn" class="text-gray-500 hover:underline cursor-pointer ms-6 w-fit">＜戻る</p>
        <h1 class="ms-3 font-mono mt-5 mb-8">シーズン一覧</h1>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-end me-5 mb-5">
            <div class="">
                <a href="{{ route('seasons.create') }}" class="hover:font-bold">+シーズンを追加</a>
            </div>
        </div>

        <div class="mb-5 p-5 flex justify-center">
            <form action="{{ route('seasons.index') }}" method="GET">
                <div class="flex mb-7">
                    <div class="me-5">
                        <label for="search" class="block text-gray-500 font-medium mb-1">リーグ名検索</label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" 
                            class="p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="me-5">
                        <label for="sort" class="block text-gray-500 font-medium ps-4 mb-3">並び替え</label>
                        <select name="sort" id="sort" class="border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">ソートを選択</option>
                            <option value="season_asc" {{ request('sort') == 'season_asc' ? 'selected' : ''}}>古い順</option>
                            <option value="league_asc" {{ request('sort') == 'league_asc' ? 'selected' : '' }}>リーグ名昇順</option>
                            <option value="league_desc" {{ request('sort') == 'league_desc' ? 'selected' : ''}}>リーグ名降順</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-center">
                    <button type="submit" class="bg-cyan-500 text-white rounded-lg px-5 py-2 cursor-pointer hover:bg-cyan-600 transition-colors duration-300">検索</button>
                </div>
            </form>
        </div>

        <div class="my-10">
            @foreach ($seasons as $season)
                <div class="max-w-lg mx-auto px-5 py-3 bg-black shadow-lg rounded-lg mb-5">
                    <div class="flex justify-between">
                        <div class="ms-3 flex flex-col text-white">
                            <h4 class="mb-0">シーズン{{ $season->year }}</h4>
                            <h2 class="my-3">{{ $season->league->name }}</h2>
                        </div>
                        <div class="flex items-center">
                            <h1 class="text-white">
                                <a href="{{ route('seasons.show', $season->id) }}" class="hover:bg-gray-400 transition-colors delay-50 duration-1000">
                                    ＞
                                </a>
                            </h1>
                        </div>
                    </div>
                </div>
            @endforeach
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
