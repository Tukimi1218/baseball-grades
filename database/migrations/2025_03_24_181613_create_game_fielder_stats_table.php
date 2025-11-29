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
        Schema::create('game_fielder_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->onDelete('cascade'); // 試合ID
            $table->foreignId('player_id')->constrained()->onDelete('cascade'); // 選手ID
            $table->foreignId('baseball_team_id')->constrained()->onDelete('cascade'); // チームID
            $table->decimal('batting_order', 4, 1)->nullable()->comment('その日の打順（代打は小数）');
            $table->decimal('batting_average', 4, 3)->nullable(); // 打率
            $table->unsignedTinyInteger('plate')->default(0); // 打席
            $table->unsignedTinyInteger('ab')->default(0); // 打数
            $table->unsignedTinyInteger('hit')->default(0); // 安打数
            $table->unsignedTinyInteger('single')->default(0); // 単打
            $table->unsignedTinyInteger('double')->default(0); // 二塁打
            $table->unsignedTinyInteger('triple')->default(0); // 三塁打
            $table->unsignedTinyInteger('home_run')->default(0); // 本塁打
            $table->unsignedSmallInteger('total_base'); // 塁打
            $table->unsignedTinyInteger('rbi')->default(0); // 打点
            $table->unsignedTinyInteger('strikeout')->default(0); // 三振
            $table->unsignedTinyInteger('sum_bb')->default(0); // 合計四死球数(bb + hb + ibb)
            $table->unsignedTinyInteger('bb')->default(0); // 四球
            $table->unsignedTinyInteger('hb')->default(0); // 死球
            $table->unsignedTinyInteger('ibb')->default(0); // 敬遠四球
            $table->unsignedTinyInteger('sacrifice_hit')->default(0); // 犠打
            $table->unsignedTinyInteger('sacrifice_fly')->default(0); // 犠飛
            $table->unsignedTinyInteger('double_play')->default(0); // 併殺打
            $table->unsignedTinyInteger('other_out')->default(0); // その他アウト
            $table->decimal('obp', 4, 3); // 出塁率
            $table->decimal('slugging_average', 4, 3); // 長打率
            $table->decimal('ops', 4, 3); // OPS
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_fielder_stats');
    }
};
