<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_ranks', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name_hi', 120);
            $table->string('name_en', 120);
            $table->boolean('is_special')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('member_profiles', function (Blueprint $table) {
            $table->foreignId('rank_id')->nullable()->after('member_code')->constrained('member_ranks')->nullOnDelete();
            $table->boolean('admin_issued')->default(false)->after('rank_id');
            $table->foreignId('issued_by')->nullable()->after('admin_issued')->constrained('users')->nullOnDelete();
        });

        $now = now();
        DB::table('member_ranks')->insert([
            ['code' => 'MEMBER', 'name_hi' => 'सदस्य', 'name_en' => 'Member', 'is_special' => false, 'sort_order' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'SPECIAL', 'name_hi' => 'विशेष सदस्य', 'name_en' => 'Special member', 'is_special' => true, 'sort_order' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'SECRETARY', 'name_hi' => 'सचिव', 'name_en' => 'Secretary', 'is_special' => true, 'sort_order' => 3, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'TREASURER', 'name_hi' => 'कोषाध्यक्ष', 'name_en' => 'Treasurer', 'is_special' => true, 'sort_order' => 4, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'PRESIDENT', 'name_hi' => 'अध्यक्ष', 'name_en' => 'President', 'is_special' => true, 'sort_order' => 5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('issued_by');
            $table->dropConstrainedForeignId('rank_id');
            $table->dropColumn('admin_issued');
        });
        Schema::dropIfExists('member_ranks');
    }
};
