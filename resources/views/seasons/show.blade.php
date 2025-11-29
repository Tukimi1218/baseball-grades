@extends('layouts.app')

@section('content')
    <div>
        <p id="backBtn" class="text-gray-500 hover:underline cursor-pointer w-fit ms-6"><戻る</p>
        <div class="my-10">
            <h1 class="text-center font-mono my-10">{{ $season->league->name }} シーズン{{ $season->year }}</h1>

            <!-- 成功メッセージ -->
            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between">
                <form action="{{ route('seasons.destroy', $season->id) }}" method="POST" 
                onsubmit="return confirm('本当に削除しますか？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 px-4 py-2 rounded-lg ms-3 text-white cursor-pointer hover:bg-red-800">
                        削除
                    </button>
                </form>
                <a href="{{ route('seasons.edit', $season->id) }}" class="me-3 px-4 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600">編集</a>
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
