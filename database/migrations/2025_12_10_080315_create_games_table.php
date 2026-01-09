<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('team1_id');
            $table->unsignedBigInteger('team2_id');
            $table->integer('team1_score')->nullable();
            $table->integer('team2_score')->nullable();

            $table->string('field');
            $table->unsignedBigInteger('referee_id');
            $table->dateTime('time');

            $table->foreign('team1_id')->references('id')->on('teams')->cascadeOnDelete();
            $table->foreign('team2_id')->references('id')->on('teams')->cascadeOnDelete();
            $table->foreign('referee_id')->references('id')->on('users')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
