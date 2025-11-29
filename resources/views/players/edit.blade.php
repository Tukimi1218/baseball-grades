@extends('layouts.app')

@section('content')
    <a href="{{ route('players.show', $player->id) }}" class="text-gray-500 hover:underline ms-6">＜戻る</a>
    <div class="mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <h1 class="ms-3 font-mono mt-5 mb-8">選手情報の編集</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-5 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex justify-center">
            <form action="{{ route('players.update', $player->id) }}" method="POST" class="" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-medium mb-2">選手名</label>
                    <input type="text" id="name" name="name" value="{{ $player->name }}" 
                        class="w-96 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="mb-4">
                    <label for="number" class="block text-gray-700 font-medium mb-2">背番号</label>
                    <input type="number" id="number" name="number" value="{{ $player->number }}" 
                        class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="000" max="999">
                </div>

                <div class="mb-4">
                    <label for="baseball_team_id" class="block text-gray-700 font-medium mb-2">所属チーム</label>
                    <select name="baseball_team_id" id="baseball_team_id" class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">チームを選択</option>
                        @foreach ($baseball_teams as $baseball_team)
                            <option value="{{ $baseball_team->id }}" {{ $player->baseballTeam->id == $baseball_team->id ? 'selected' : '' }}>{{ $baseball_team->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="player_type" class="block text-gray-700 font-medium mb-2">登録</label>
                    <input type="text" id="player_type" name="player_type" value="{{ $player->player_type }}" 
                        class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="mb-4">
                    <label for="age" class="block text-gray-700 font-medium mb-2">年齢</label>
                    <input type="number" id="age" name="age" value="{{ $player->age }}" 
                        class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="16" max="60">
                </div>

                <div class="mb-4">
                    <label for="height" class="block text-gray-700 font-medium mb-2">身長</label>
                    <input type="number" id="height" name="height" value="{{ $player->height }}" 
                        class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="150" max="255">
                </div>

                <div class="mb-4">
                    <label for="weight" class="block text-gray-700 font-medium mb-2">体重</label>
                    <input type="number" id="weight" name="weight" value="{{ $player->weight }}" 
                        class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="30" max="255">
                </div>

                <div class="mb-4">
                    <label for="position" class="block text-gray-700 font-medium mb-2">守備位置</label>
                    <input type="text" id="position" name="position" value="{{ $player->position }}" 
                        class="w-80 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="mb-4">
                    <label for="year" class="block text-gray-700 font-medium mb-2">プロ通算年数</label>
                    <input type="number" id="year" name="year" value="{{ $player->year }}" 
                        class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required min="1" max="50">
                </div>

                <div class="mb-4">
                    <label for="career" class="block text-gray-700 font-medium mb-2">経歴</label>
                    <textarea id="career" name="career" class="w-lg p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        {{ $player->career }}
                    </textarea>
                </div>

                <div class="mb-4">
                    <label for="title" class="block text-gray-700 font-medium mb-2">獲得タイトル</label>
                    <textarea id="title" name="title" class="w-lg p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        {{ $player->title }}
                    </textarea>
                </div>

                <div class="mb-4">
                    <label for="note" class="block text-gray-700 font-medium mb-2">備考</label>
                    <textarea id="note" name="note" class="w-lg p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        {{ $player->note }}
                    </textarea>
                </div>

                <div class="mb-4">
                    <label for="image" class="block text-gray-700 font-medium mb-2">選手の宣材写真</label>
                    <input type="file" name="image" id="image" accept="image/*" class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- 写真プレビュー専用 -->
                <div class="flex justify-center my-5">
                    <div class="">
                        <img src="{{ asset('storage/' . $player->image) }}" alt="変更前の選手の宣材写真" style="width: 300px; height: 400px;">
                    </div>
                    <div class="">
                        <img id="previewImage" src="#" alt="画像プレビュー" class="hidden" style="width: 300px; height: 400px;">
                    </div>
                </div>

                <div class="flex justify-end items-center my-20">
                    <button type="submit" class="bg-blue-500 text-white py-2 px-5 rounded-lg hover:bg-blue-600 text-xl">更新</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const imageInput = document.getElementById('image');
            const previewImage = document.getElementById('previewImage');

            imageInput.addEventListener("change", function (event) {
                const file = event.target.files[0];

                if (file) {
                    const validTypes = ["image/jpeg", "image/png", "image/gif", "image/webp", "image/jpg"];
                    if (!validTypes.includes(file.type)) {
                        alert("対応している画像形式(JPEG, PNG, GIF, WebP, JPG)を選択してください。");
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImage.src = e.target.result;
                        previewImage.classList.remove("hidden");
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewImage.removeAttribute("src");
                    previewImage.classList.add("hidden");
                } 
            });
        });
    </script>
@endsection
