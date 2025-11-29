<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('season_id')->constrained()->onDelete('cascade'); // シーズンID
            $table->date('date'); // 試合日
            $table->unsignedTinyInteger('game');
            $table->string('url')->nullable();
            $table->foreignId('home_team_id')->constrained('baseball_teams')->onDelete('cascade'); // ホームチーム
            $table->foreignId('away_team_id')->constrained('baseball_teams')->onDelete('cascade'); // アウェイチーム
            $table->string('venue', 100); // 球場名
            $table->unsignedTinyInteger('home_score')->default(0); // ホームチーム得点
            $table->unsignedTinyInteger('away_score')->default(0); // アウェイチーム得点
            $table->boolean('is_finished')->default(false); // 試合完了フラグ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
