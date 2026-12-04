<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_crawls', function (Blueprint $table) {
            $table->id();
            $table->string('start_url', 2048);
            $table->string('host', 255)->index();
            $table->string('status', 20)->default('completed');
            $table->unsignedSmallInteger('pages_crawled')->default(0);
            $table->unsignedSmallInteger('broken_links')->default(0);
            $table->unsignedSmallInteger('missing_titles')->default(0);
            $table->unsignedSmallInteger('missing_descriptions')->default(0);
            $table->json('results')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_crawls');
    }
};
