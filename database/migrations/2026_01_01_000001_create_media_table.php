<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->string('disk');
            $table->string('path');
            $table->string('filename');
            $table->string('original_name');
            $table->string('mime_type');
            $table->string('extension', 16);
            $table->unsignedBigInteger('size');
            $table->string('checksum', 64)->index();     // sha256
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->float('duration')->nullable();        // sekundy
            $table->string('alt')->nullable();
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->json('tags')->nullable();
            // uploaded_by: ID użytkownika BEZ FK cross-module (autonomia §0.8)
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
