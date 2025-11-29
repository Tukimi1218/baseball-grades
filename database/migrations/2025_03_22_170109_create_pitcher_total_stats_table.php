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
        Schema::create('pitcher_total_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('pitching')->default(0);
            $table->decimal('defense_rate', 5, 2);
            $table->unsignedInteger('out');
            $table->unsignedInteger('damage');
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
            $table->unsignedInteger('strikeout');
            $table->decimal('strikeout_rate', 5, 3); // 奪三振率
            $table->unsignedInteger('sum_bb'); // 合計与四死球数(bb + hb)
            $table->unsignedInteger('bb');
            $table->unsignedInteger('hb');
            $table->unsignedSmallInteger('wp');
            $table->unsignedSmallInteger('bork');
            $table->unsignedInteger('batter');
            $table->unsignedInteger('single');
            $table->unsignedSmallInteger('home_run');
            $table->unsignedInteger('hit');
            $table->decimal('hit_rate', 4, 3);
            $table->decimal('k_bb', 5, 2);
            $table->decimal('whip', 4, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pitcher_total_stats');
    }
};
