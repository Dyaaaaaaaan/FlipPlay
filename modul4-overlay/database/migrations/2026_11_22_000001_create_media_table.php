<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->enum('type', ['anime', 'drama', 'manga', 'light_novel']);
            $table->unsignedSmallInteger('year');
            $table->json('genres');
            $table->decimal('rating', 3, 1)->default(0);
            $table->unsignedInteger('units')->default(0); // episode / chapter / volume
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
