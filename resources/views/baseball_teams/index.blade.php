@extends('layouts.app')

@section('content')
    <div class="">
        <h1 class="ms-3 font-mono mt-5 mb-8">チーム一覧</h1>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-end me-5">
            <div>
                <p>
                    <a href="{{ route('baseball_teams.create') }}" class="hover:font-bold">
                        +チームの追加
                    </a>
                </p>
            </div>
        </div>
        <hr class="mb-15 mt-4">

        <div class="ms-5 me-5">
            <hr class="mt-10 mb-5 text-gray-400">
            @foreach ($baseball_teams as $baseball_team) 
                <h2 class=""><a href="{{ route('baseball_teams.show', $baseball_team->id) }}">{{ $baseball_team->name }}</a></h2>
                <hr class="my-5 text-gray-400">
            @endforeach
        </div>
    </div>
@endsection
