<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_media', function (Blueprint $table) {
            $table->string('badge_text_en', 160)->nullable()->after('badge_text');
            $table->string('headline_en', 200)->nullable()->after('headline');
            $table->string('subtitle_en', 300)->nullable()->after('subtitle');
            $table->string('cta_text_en', 80)->nullable()->after('cta_text');
        });
    }

    public function down(): void
    {
        Schema::table('site_media', function (Blueprint $table) {
            $table->dropColumn(['badge_text_en', 'headline_en', 'subtitle_en', 'cta_text_en']);
        });
    }
};
