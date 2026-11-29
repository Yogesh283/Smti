<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_media', function (Blueprint $table) {
            $table->string('badge_text', 160)->nullable()->after('title');
            $table->string('headline', 200)->nullable()->after('badge_text');
            $table->string('subtitle', 300)->nullable()->after('headline');
            $table->string('cta_text', 80)->nullable()->after('subtitle');
            $table->string('cta_url', 255)->nullable()->after('cta_text');
        });
    }

    public function down(): void
    {
        Schema::table('site_media', function (Blueprint $table) {
            $table->dropColumn(['badge_text', 'headline', 'subtitle', 'cta_text', 'cta_url']);
        });
    }
};
