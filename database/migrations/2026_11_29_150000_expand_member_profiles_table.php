<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->string('headline', 160)->nullable()->after('member_code');
            $table->text('about')->nullable()->after('headline');
            $table->string('city', 80)->nullable()->after('about');
            $table->string('district', 80)->nullable()->after('city');
            $table->string('state', 80)->nullable()->after('district');
            $table->string('occupation', 120)->nullable()->after('state');
            $table->string('address', 255)->nullable()->after('occupation');
        });
    }

    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->dropColumn(['headline', 'about', 'city', 'district', 'state', 'occupation', 'address']);
        });
    }
};
