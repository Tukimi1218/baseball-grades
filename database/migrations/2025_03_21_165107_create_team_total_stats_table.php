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
        Schema::create('team_total_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('baseball_team_id')->constrained()->onDelete('cascade');
            $table->unsignedSmallInteger('game');
            $table->unsignedSmallInteger('win');
            $table->unsignedSmallInteger('lose');
            $table->integer('bank')->default(0);
            $table->decimal('win_rate', 4, 3);
            $table->decimal('lead', 4, 1);
            $table->unsignedInteger('score');
            $table->unsignedInteger('damage');
            $table->unsignedInteger('ab');
            $table->unsignedInteger('out');
            $table->unsignedInteger('hit');
            $table->unsignedInteger('home_run');
            $table->unsignedInteger('total_base');
            $table->unsignedInteger('sum_bb');
            $table->unsignedInteger('bb');
            $table->unsignedInteger('hb');
            $table->unsignedSmallInteger('ibb');
            $table->unsignedSmallInteger('sacrifice_hit')->default(0); // 犠打数
            $table->unsignedSmallInteger('sacrifice_fly')->default(0); // 犠飛数
            $table->decimal('obp', 4, 3)->nullable(); // 出塁率
            $table->decimal('slugging_average', 4, 3)->nullable(); // 長打率
            $table->decimal('ops', 4, 3)->nullable(); // OPS
            $table->decimal('batting_average', 4, 3);
            $table->decimal('defense_rate', 4, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_total_stats');
    }
};
