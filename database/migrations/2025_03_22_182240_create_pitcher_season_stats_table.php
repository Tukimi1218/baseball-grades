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
        Schema::create('pitcher_season_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->onDelete('cascade');
            $table->foreignId('season_id')->constrained()->onDelete('cascade');
            $table->foreignId('baseball_team_id')->constrained()->onDelete('cascade');
            $table->unsignedSmallInteger('pitching')->default(0);
            $table->decimal('defense_rate', 5, 2);
            $table->unsignedSmallInteger('out');
            $table->unsignedSmallInteger('damage');
            $table->unsignedSmallInteger('starter');
            $table->unsignedSmallInteger('cg');
            $table->unsignedSmallInteger('shutout');
            $table->unsignedSmallInteger('qs');
            $table->unsignedSmallInteger('hqs');
            $table->unsignedSmallInteger('win');
            $table->unsignedSmallInteger('lose');
            $table->unsignedSmallInteger('hold');
            $table->unsignedSmallInteger('save');
            $table->decimal('win_rate', 4, 3);
            $table->decimal('qs_rate', 4, 2);
            $table->unsignedSmallInteger('strikeout');
            $table->decimal('strikeout_rate', 5, 3); // 奪三振率
            $table->unsignedSmallInteger('sum_bb'); // 合計与四死球数(bb + hb)
            $table->unsignedSmallInteger('bb');
            $table->unsignedSmallInteger('hb');
            $table->unsignedSmallInteger('wp');
            $table->unsignedSmallInteger('bork');
            $table->unsignedSmallInteger('batter');
            $table->unsignedSmallInteger('single');
            $table->unsignedSmallInteger('home_run');
            $table->unsignedSmallInteger('hit');
            $table->decimal('hit_rate', 4, 3);
            $table->decimal('k_bb', 5, 2);
            $table->decimal('whip', 4, 2);
            $table->boolean('qualifying')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pitcher_season_stats');
    }
};
