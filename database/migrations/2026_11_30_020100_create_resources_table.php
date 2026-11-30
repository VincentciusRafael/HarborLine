<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('type'); // link|note
            $table->string('url')->nullable();
            $table->text('body')->nullable();
            $table->string('status')->default('pending'); // pending|published|removed
            $table->foreignId('added_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('opportunity_resource', function (Blueprint $table) {
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resource_id')->constrained()->cascadeOnDelete();

            $table->unique(['opportunity_id', 'resource_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunity_resource');
        Schema::dropIfExists('resources');
    }
};
