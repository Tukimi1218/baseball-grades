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
        Schema::create('fielder_season_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->onDelete('cascade');
            $table->foreignId('season_id')->constrained()->onDelete('cascade');
            $table->foreignId('baseball_team_id')->constrained()->onDelete('cascade');
            $table->unsignedSmallInteger('game')->default(0);
            $table->decimal('batting_average', 4, 3);
            $table->unsignedSmallInteger('ab');
            $table->unsignedSmallInteger('plate');
            $table->unsignedSmallInteger('hit');
            $table->unsignedSmallInteger('single');
            $table->unsignedSmallInteger('double');
            $table->unsignedSmallInteger('triple');
            $table->unsignedSmallInteger('home_run');
            $table->unsignedSmallInteger('total_base');
            $table->unsignedSmallInteger('rbi');
            $table->unsignedSmallInteger('strikeout');
            $table->decimal('strikeout_rate', 4, 3); // 三振率
            $table->unsignedSmallInteger('sum_bb'); // 合計四死球数(bb + hb + ibb)
            $table->unsignedSmallInteger('bb');
            $table->unsignedSmallInteger('hb');
            $table->unsignedSmallInteger('ibb');
            $table->unsignedSmallInteger('sacrifice_hit');
            $table->unsignedSmallInteger('sacrifice_fly');
            $table->unsignedSmallInteger('double_play');
            $table->unsignedSmallInteger('other_out');
            $table->decimal('obp', 4, 3);
            $table->decimal('slugging_average', 4, 3);
            $table->decimal('ops', 4, 3);
            $table->boolean('qualifying')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fielder_season_stats');
    }
};
