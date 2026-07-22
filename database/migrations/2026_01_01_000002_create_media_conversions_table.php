<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_conversions', function (Blueprint $table): void {
            $table->id();
            // FK wewnątrz modułu (dozwolone; zakaz dotyczy FK cross-module)
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->string('name');            // 'thumb' | 'webp' | ...
            $table->string('disk');
            $table->string('path');
            $table->string('mime');
            $table->unsignedBigInteger('size');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['media_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_conversions');
    }
};
