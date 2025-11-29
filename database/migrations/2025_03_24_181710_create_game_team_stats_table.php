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
        Schema::create('game_team_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->onDelete('cascade'); // 試合ID
            $table->foreignId('baseball_team_id')->constrained()->onDelete('cascade'); // チームID
            $table->unsignedTinyInteger('score')->default(0); // 得点
            $table->unsignedTinyInteger('damage')->default(0); // 失点
            $table->boolean('is_win')->default(false); // チームが勝ったかどうか(1->win, 0->lose)
            $table->unsignedTinyInteger('ab')->default(0); // 試合の総打数
            $table->unsignedTinyInteger('out'); // 試合の総アウト数
            $table->unsignedTinyInteger('hit')->default(0); // 安打数(ホームラン含む)
            $table->unsignedTinyInteger('home_run')->default(0); // ホームラン数
            $table->unsignedTinyInteger('total_base'); // 総塁打数
            $table->unsignedTinyInteger('sum_bb')->default(0); // 総四死球数(bb + hb + ibb)
            $table->unsignedTinyInteger('bb')->default(0); // 四球数
            $table->unsignedTinyInteger('hb')->default(0); // 死球数
            $table->unsignedTinyInteger('ibb')->default(0); // 敬遠四球数
            $table->unsignedTinyInteger('sacrifice_hit')->default(0); // 犠打数
            $table->unsignedTinyInteger('sacrifice_fly')->default(0); // 犠飛数
            $table->decimal('obp', 4, 3)->nullable(); // チーム出塁率
            $table->decimal('slugging_average', 4, 3)->nullable(); // チーム長打率
            $table->decimal('ops', 4, 3)->nullable(); // チームOPS
            $table->decimal('batting_average', 4, 3)->nullable(); // チーム打率
            $table->decimal('defense_rate', 4, 2)->nullable(); // チーム防御率
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_team_stats');
    }
};
