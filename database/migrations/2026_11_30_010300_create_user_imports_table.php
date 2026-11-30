<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imported_by')->constrained('users')->cascadeOnDelete();
            $table->string('original_filename');
            $table->string('status')->default('pending'); // pending|processing|done
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('success_count')->default(0);
            $table->unsignedInteger('failure_count')->default(0);
            $table->timestamps();
        });

        Schema::create('user_import_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_import_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('row_number');
            $table->string('email')->nullable();
            $table->string('status'); // ok|error
            $table->string('message')->nullable();
            $table->timestamps();

            $table->index(['user_import_id', 'row_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_import_rows');
        Schema::dropIfExists('user_imports');
    }
};
