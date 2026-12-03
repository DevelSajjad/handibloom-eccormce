<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('initials', 4);
            $table->unsignedTinyInteger('stars');
            $table->string('date_label');
            $table->boolean('verified')->default(true);
            $table->boolean('photos')->default(false);
            $table->string('title');
            $table->text('body');
            $table->unsignedInteger('helpful')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
