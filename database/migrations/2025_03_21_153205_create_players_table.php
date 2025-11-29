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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('number');
            $table->foreignId('baseball_team_id')->constrained()->onDelete('cascade');
            $table->enum('player_type', ['野手', '投手', '二刀流']);
            $table->unsignedTinyInteger('age');
            $table->unsignedTinyInteger('height');
            $table->unsignedTinyInteger('weight');
            $table->string('position');
            $table->unsignedTinyInteger('year');
            $table->text('career');
            $table->text('title')->nullable();
            $table->text('note')->nullable();
            $table->string('image')->nullable();
            $table->boolean('retirement')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
