@extends('layouts.app')

@section('content')
    <div class="">
        <h1 class="ms-3 font-mono mt-5 mb-8">リーグ一覧</h1>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-end me-5">
            <div>
                <p>
                    <a href="{{ route('leagues.create') }}" class="hover:font-bold">
                        +リーグの追加
                    </a>
                </p>
            </div>
        </div>
        <hr class="mb-15 mt-4">

        <div class="ms-5 me-5">
            <hr class="mt-10 mb-5 text-gray-400">
            @foreach ($leagues as $league) 
                <div class="flex justify-between">
                    <h2 class=""><a href="{{ route('seasons.index', ['search' => $league->name]) }}">{{ $league->name }}</a></h2>
                    <div class="flex items-end gap-20">
                        <a href="{{ route('leagues.edit', $league->id) }}" class="bg-yellow-500 text-white rounded-lg px-1 hover:bg-yellow-600">
                            編集
                        </a>
                        <form action="{{ route('leagues.destroy', $league->id) }}" method="POST"
                            onsubmit="return confirm('本当に削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-1 rounded-lg hover:bg-red-800 cursor-pointer">
                                削除
                            </button>
                        </form>
                    </div>
                </div>
                <hr class="my-5 text-gray-400">
            @endforeach
        </div>
    </div>
@endsection
