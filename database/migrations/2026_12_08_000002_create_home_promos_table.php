<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_promos', function (Blueprint $table) {
            $table->id();
            $table->string('kicker', 80)->nullable();
            $table->string('title_top', 80);
            $table->string('title_accent', 80)->nullable();
            $table->text('body')->nullable();
            $table->string('button_label', 60)->nullable();
            $table->string('link_url', 255)->nullable();
            $table->string('art', 60)->default('art-candle');
            $table->string('image')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_promos');
    }
};
