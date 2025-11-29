@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <h1 class="font-mono mb-10 mt-5 ms-3">シーズンの作成</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-5 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('seasons.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="year" class="block text-gray-700 font-medium mb-2">シーズン</label>
                <input type="number" id="year" name="year" class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="1" madx="255">
            </div>
            <div class="mb-4">
                <label for="league" class="block text-gray-700 font-medium mb-2">リーグ名</label>
                <select id="league" name="league_id" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">リーグ名を選択</option>
                    @foreach ($leagues as $league)
                        <option value="{{ $league->id }}" {{ old('league_id') == $league->id ? 'selected' : '' }}>{{ $league->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-10 flex justify-between items-center">
                <a href="{{ route('seasons.index') }}" class="text-gray-500 hover:underline">戻る</a>
                <button type="submit" class="px-4 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600">作成</button>
            </div>
        </form>
    </div>
@endsection
