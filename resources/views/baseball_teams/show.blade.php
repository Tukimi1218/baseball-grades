@extends('layouts.app')

@section('content')
    <a href="{{ route('baseball_teams.index') }}" class="text-gray-500 hover:underline ms-6">＜戻る</a>
    <div class="mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <h1 class="font-mono mt-5 mb-10 text-center">{{ $baseball_team->name }}</h1>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-5">
            <p class="text-gray-700 font-mono">チーム名: <span class="font-semibold">{{ $baseball_team->name }}</span></p>
        </div>

        <div class="mb-5">
            <div class="mb-20 mt-10">
                <hr class="text-gray-300 my-5">
                @foreach ($players as $player)
                    <div class="flex">
                        <div class="ms-5">
                            <a href="{{ route('players.show', $player->id) }}">
                                <img src="{{ asset('storage/' . $player->image) }}" alt="選手の宣材写真" class="" style="width: 60px;">
                            </a>
                        </div>
                        <div class="w-full me-3 flex justify-between hover:bg-gray-400 transition-colors duration-1000">
                            <a href="{{ route('players.show', $player->id) }}">
                                <div class="flex h-full">
                                    <!-- 背番号を強調 -->
                                    <div class="me-10 flex items-end">
                                        <div class="text-2xl bg-black text-white px-2">{{ $player->number }}</div> 
                                    </div>
                                    <div class="me-10 flex items-center">
                                        <p class="font-mono font-bold sm:text-4xl">{{ $player->name }}</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <hr class="text-gray-300 my-5">
                @endforeach
            </div>
        </div>

        <div class="my-20 flex justify-between">
            <form action="{{ route('baseball_teams.destroy', $baseball_team->id) }}" method="POST"
                onsubmit="return confirm('本当に削除しますか？');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-800 cursor-pointer">
                    削除
                </button>
            </form>

            <a href="{{ route('baseball_teams.edit', $baseball_team->id) }}" class="bg-yellow-500 text-white py-2 px-4 rounded-lg hover:bg-yellow-600">
                編集
            </a>
        </div>
    </div>
@endsection
