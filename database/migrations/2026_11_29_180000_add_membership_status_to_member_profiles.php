<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->string('membership_status', 20)->default('pending')->after('kyc_verified_at');
            $table->timestamp('joined_at')->nullable()->after('membership_status');
            $table->unsignedInteger('membership_amount')->default(100)->after('joined_at');
        });
    }

    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->dropColumn(['membership_status', 'joined_at', 'membership_amount']);
        });
    }
};
