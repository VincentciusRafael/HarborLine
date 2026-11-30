<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('major')->nullable()->after('password');
            $table->unsignedTinyInteger('year_of_study')->nullable()->after('major');
            $table->string('program_track')->nullable()->after('year_of_study'); // regular|xcel_3_1, validated in app
            $table->boolean('peer_visible')->default(false)->after('program_track');
            $table->string('contact_method', 200)->nullable()->after('peer_visible');
            $table->boolean('contact_consent')->default(false)->after('contact_method');
            $table->string('locale', 5)->nullable()->after('contact_consent');
            $table->string('timezone')->nullable()->after('locale');
            $table->timestamp('terms_accepted_at')->nullable()->after('timezone');
            $table->string('terms_version')->nullable()->after('terms_accepted_at');
            $table->boolean('must_change_password')->default(false)->after('terms_version');
            $table->timestamp('deactivated_at')->nullable()->after('must_change_password');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'major', 'year_of_study', 'program_track', 'peer_visible',
                'contact_method', 'contact_consent', 'locale', 'timezone',
                'terms_accepted_at', 'terms_version', 'must_change_password',
                'deactivated_at', 'deleted_at',
            ]);
        });
    }
};
