<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Standing platform capability (standard §3.3) — present in every project regardless of
     * whether a feature actually calls an LLM. Harborline has no AI feature wired to this in
     * the MVP (docs/DECISIONS.md), so this table only ever gets read/written from the settings page.
     */
    public function up(): void
    {
        Schema::create('llm_settings', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->nullable(); // openai|anthropic|local|custom — open string, not a closed enum
            $table->string('mode')->default('cloud'); // cloud|local
            $table->text('api_key')->nullable(); // encrypted cast — never stored or shown in plaintext
            $table->string('base_url')->nullable();
            $table->string('model_name')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('llm_settings');
    }
};
