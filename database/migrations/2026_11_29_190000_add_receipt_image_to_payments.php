<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('donor_address', 255)->nullable()->after('note');
            $table->string('amount_in_words', 255)->nullable()->after('donor_address');
            $table->string('receipt_image_path')->nullable()->after('amount_in_words');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['donor_address', 'amount_in_words', 'receipt_image_path']);
        });
    }
};
