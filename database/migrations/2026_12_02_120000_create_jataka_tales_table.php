<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jataka_tales', function (Blueprint $table) {
            $table->id();
            $table->string('story_title');
            $table->string('moral_line');
            $table->string('age_band');
            $table->date('told_on')->nullable();
            $table->boolean('told')->default(false);
            $table->string('narrator');
            $table->text('script')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jataka_tales');
    }
};
