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
        Schema::create('game_pitcher_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->onDelete('cascade'); // 試合ID
            $table->foreignId('player_id')->constrained()->onDelete('cascade'); // 選手ID
            $table->foreignId('baseball_team_id')->constrained()->onDelete('cascade'); // チームID
            $table->unsignedTinyInteger('appearance_order')->nullable()->comment('その日の登板順');
            $table->decimal('defense_rate', 5, 2)->nullable(); // 防御率
            $table->unsignedTinyInteger('out')->default(0); // アウト数
            $table->unsignedTinyInteger('damage')->default(0); // 失点
            $table->unsignedTinyInteger('batter')->default(0); // 対戦打者数
            $table->unsignedTinyInteger('single')->default(0); // 被単打(被本塁打以外の安打)
            $table->unsignedTinyInteger('home_run')->default(0); // 被本塁打
            $table->unsignedTinyInteger('hit')->default(0); // 被安打数
            $table->unsignedTinyInteger('strikeout')->default(0); // 奪三振
            $table->unsignedTinyInteger('sum_bb'); // 合計与四死球数(bb + hb)
            $table->unsignedTinyInteger('bb')->default(0); // 与四球
            $table->unsignedTinyInteger('hb')->default(0); // 与死球
            $table->unsignedTinyInteger('wp')->default(0); // 暴投
            $table->unsignedTinyInteger('bork')->default(0); // ボーク
            $table->boolean('starter')->default(false); // 先発登板
            $table->boolean('cg')->default(false); // 完投
            $table->boolean('shutout')->default(false); // 完封
            $table->boolean('qs')->default(false); // QS
            $table->boolean('hqs')->default(false); // HQS
            $table->boolean('win')->default(false); // 勝利投手
            $table->boolean('lose')->default(false); // 敗戦投手
            $table->boolean('hold')->default(false); // ホールド
            $table->boolean('save')->default(false); // セーブ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_pitcher_stats');
    }
};
