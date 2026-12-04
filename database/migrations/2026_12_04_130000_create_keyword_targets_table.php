<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keyword_targets', function (Blueprint $table) {
            $table->id();
            $table->string('keyword', 255);
            $table->string('target_url', 2048);
            $table->string('target_domain', 255)->index();
            $table->string('location_name', 100)->default('India');
            $table->unsignedInteger('location_code')->default(2356);
            $table->string('language_code', 10)->default('en');
            $table->string('device', 20)->default('desktop');
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->index(['target_domain', 'status']);
        });
        Schema::create('rank_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keyword_target_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->nullable();
            $table->string('found_url', 2048)->nullable();
            $table->string('serp_feature', 100)->nullable();
            $table->string('provider', 50);
            $table->timestamp('checked_at')->index();
            $table->timestamps();
            $table->index(['keyword_target_id', 'checked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rank_snapshots');
        Schema::dropIfExists('keyword_targets');
    }
};
