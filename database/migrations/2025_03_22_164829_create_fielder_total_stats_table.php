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
        Schema::create('fielder_total_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('game')->default(0);
            $table->decimal('batting_average', 4, 3);
            $table->unsignedInteger('ab');
            $table->unsignedInteger('plate');
            $table->unsignedInteger('hit');
            $table->unsignedSmallInteger('single');
            $table->unsignedSmallInteger('double');
            $table->unsignedSmallInteger('triple');
            $table->unsignedSmallInteger('home_run');
            $table->unsignedInteger('total_base');
            $table->unsignedInteger('rbi');
            $table->unsignedInteger('strikeout');
            $table->decimal('strikeout_rate', 4, 3); // 三振率
            $table->unsignedInteger('sum_bb'); // 合計四死球数(bb + hb + ibb)
            $table->unsignedInteger('bb');
            $table->unsignedSmallInteger('hb');
            $table->unsignedSmallInteger('ibb');
            $table->unsignedSmallInteger('sacrifice_hit');
            $table->unsignedSmallInteger('sacrifice_fly');
            $table->unsignedSmallInteger('double_play');
            $table->unsignedInteger('other_out');
            $table->decimal('obp', 4, 3);
            $table->decimal('slugging_average', 4, 3);
            $table->decimal('ops', 4, 3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fielder_total_stats');
    }
};
