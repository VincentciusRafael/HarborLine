<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Singleton table (always exactly one row, id=1) — superadmin-editable platform settings
     * that need to change at runtime without a redeploy (standard §3.1). Values here override
     * the `.env`-derived defaults in config/platform.php when present.
     */
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();
            $table->string('platform_name')->nullable();
            $table->boolean('guides_floating_button_enabled')->default(true);
            $table->string('default_locale', 5)->nullable();
            $table->string('default_timezone')->nullable();
            $table->unsignedTinyInteger('password_min_length')->default(8);
            $table->boolean('maintenance_mode')->default(false);
            $table->string('maintenance_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
    }
};
