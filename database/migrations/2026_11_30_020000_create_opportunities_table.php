<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Status and category are plain strings validated in the application, not DB enums
     * (standard §10.5 — keeps the schema portable across MySQL/MariaDB/Postgres).
     */
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description');
            $table->string('category'); // scholarship|competition|event
            $table->foreignId('organizer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source_url')->nullable();
            $table->timestamp('deadline_at')->nullable(); // UTC; null = rolling / no deadline
            $table->timestamp('event_start_at')->nullable();
            $table->string('location')->nullable();
            $table->string('status')->default('pending'); // pending|published|rejected|archived
            $table->string('rejection_reason')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'deadline_at']);
            $table->index('category');
        });

        Schema::create('opportunity_majors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->string('major'); // empty set on an opportunity = open to all majors

            $table->unique(['opportunity_id', 'major']);
        });

        Schema::create('opportunity_interests', function (Blueprint $table) {
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('interest_id')->constrained()->cascadeOnDelete();

            $table->unique(['opportunity_id', 'interest_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunity_interests');
        Schema::dropIfExists('opportunity_majors');
        Schema::dropIfExists('opportunities');
    }
};
