<header class="bg-blue-700 text-white py-8">
    <div class="mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold ms-10"><a href="{{ route('games.index') }}">野球成績サイト</a></h1>
        <nav>
            <ul class="flex space-x-5 me-10">
                <li><a href="{{ route('team_season_stats.index') }}" class="hover:underline">順位表</a></li>
                <li><a href="{{ route('leagues.index') }}" class="hover:underline">リーグ</a></li>
                <li><a href="{{ route('baseball_teams.index') }}" class="hover:underline">チーム</a></li>
                <li><a href="{{ route('seasons.index') }}" class="hover:underline">シーズン</a></li>
                <li><a href="{{ route('players.index') }}" class="hover:underline">選手</a></li>
                <li><a href="{{ route('fielder_stats.index') }}" class="hover:underline">野手成績</a></li>
                <li><a href="{{ route('pitcher_stats.index') }}" class="hover:underline">投手成績</a></li>
                <li><a href="{{ route('games.create') }}">試合作成</a></li>
            </ul>
        </nav>
    </div>
</header>
