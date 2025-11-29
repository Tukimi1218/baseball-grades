@extends('layouts.app')

@section('content')
    <a href="{{ route('leagues.index') }}" class="text-gray-500 hover:underline ms-6">＜戻る</a>
    <div class="mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <h1 class="font-mono mt-5 mb-10 text-center">{{ $league->name }}</h1>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-5">
            <p class="text-gray-700 font-mono">リーグ名: <span class="font-semibold">{{ $league->name }}</span></p>
        </div>

        <div class="mb-5">
            <div class="mb-20 mt-10">
                <hr class="text-gray-300 my-5">
                
                <div class="my-10">
                    @foreach ($seasons as $season)
                        <div class="max-w-lg mx-auto px-5 py-3 bg-black shadow-lg rounded-lg mb-5">
                            <div class="flex justify-between">
                                <div class="ms-3 flex flex-col text-white">
                                    <h1 class="my-3">シーズン{{ $season->year }}</h1>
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
                        
                <hr class="text-gray-300 my-5">
            </div>
        </div>

        <div class="my-20 flex justify-between">
            <form action="{{ route('leagues.destroy', $league->id) }}" method="POST"
                onsubmit="return confirm('本当に削除しますか？');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-800 cursor-pointer">
                    削除
                </button>
            </form>

            <a href="{{ route('leagues.edit', $league->id) }}" class="bg-yellow-500 text-white py-2 px-4 rounded-lg hover:bg-yellow-600">
                編集
            </a>
        </div>
    </div>
@endsection
