<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('seo_research_reports', function (Blueprint $table) {
            $table->id(); $table->string('type',40)->index(); $table->string('target',255)->nullable()->index();
            $table->string('competitor',255)->nullable(); $table->string('keyword',255)->nullable();
            $table->unsignedInteger('location_code')->default(2356); $table->string('language_code',10)->default('en');
            $table->json('data'); $table->decimal('provider_cost',12,6)->nullable(); $table->string('provider',50)->default('dataforseo'); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('seo_research_reports'); }
};
