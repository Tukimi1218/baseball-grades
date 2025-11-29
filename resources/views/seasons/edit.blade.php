@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <h1 class="font-mono ms-3 mt-5 mb-10">シーズン情報の編集</h1>
        
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-5 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('seasons.update', $season->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="year" class="block text-gray-700 font-medium mb-2">シーズン</label>
                <input type="number" id="year" name="year" value="{{ $season->year }}" 
                    class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mt-10 flex justify-between items-center">
                <a href="{{ route('seasons.show', $season->id) }}" class="text-gray-500 hover:underline">
                    戻る
                </a>
                <button type="submit" class="bg-blue-500 px-4 py-2 text-white rounded-lg cursor-pointer hover:bg-blue-600">
                    更新
                </button>
            </div>
        </form>
    </div>
@endsection
