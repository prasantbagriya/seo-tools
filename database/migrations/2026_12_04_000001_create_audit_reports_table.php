<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('audit_reports', function (Blueprint $table) {
            $table->id();
            $table->string('url', 2048);
            $table->string('host', 255)->index();
            $table->unsignedTinyInteger('score')->default(0);
            $table->unsignedSmallInteger('status')->nullable();
            $table->json('summary')->nullable();
            $table->json('issues')->nullable();
            $table->json('metrics')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_reports');
    }
};
