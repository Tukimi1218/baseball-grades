@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <h1 class="ms-3 font-mono mt-5 mb-10">チーム情報の編集</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-5 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="">
            <form action="{{ route('baseball_teams.update', $baseball_team->id) }}" method="POST" class="">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-medium mb-2">チーム名</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $baseball_team->name)  }}" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="flex justify-between items-center mt-10">
                    <a href="{{ route('baseball_teams.show', $baseball_team->id) }}" class="text-gray-500 hover:underline">戻る</a>
                    <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600">更新</button>
                </div>
            </form>
        </div>
    </div>
@endsection
