<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('whatsapp_status', 30)->nullable()->after('note');
            $table->timestamp('whatsapp_sent_at')->nullable()->after('whatsapp_status');
            $table->string('whatsapp_error', 255)->nullable()->after('whatsapp_sent_at');
        });

        Schema::table('item_offers', function (Blueprint $table) {
            $table->string('whatsapp_status', 30)->nullable()->after('status');
            $table->timestamp('whatsapp_sent_at')->nullable()->after('whatsapp_status');
            $table->string('whatsapp_error', 255)->nullable()->after('whatsapp_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_status', 'whatsapp_sent_at', 'whatsapp_error']);
        });

        Schema::table('item_offers', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_status', 'whatsapp_sent_at', 'whatsapp_error']);
        });
    }
};
