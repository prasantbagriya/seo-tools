<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('crawl_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crawl_run_id')->constrained()->cascadeOnDelete();
            $table->text('url');
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->text('title')->nullable();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('h1_count')->default(0);
            $table->text('canonical')->nullable();
            $table->unsignedInteger('word_count')->default(0);
            $table->unsignedInteger('images_missing_alt')->default(0);
            $table->json('issues')->nullable();
            $table->timestamps();
            $table->unique(['crawl_run_id', 'url']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crawl_pages');
    }
};
