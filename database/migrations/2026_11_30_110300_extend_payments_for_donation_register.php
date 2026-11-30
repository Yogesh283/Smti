<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'source')) {
                $table->string('source', 20)->default('online')->after('type');
            }
            if (! Schema::hasColumn('payments', 'donor_name')) {
                $table->string('donor_name')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('payments', 'donor_mobile')) {
                $table->string('donor_mobile', 20)->nullable()->after('donor_name');
            }
            if (! Schema::hasColumn('payments', 'donor_photo_path')) {
                $table->string('donor_photo_path')->nullable()->after('donor_address');
            }
            if (! Schema::hasColumn('payments', 'show_mobile_public')) {
                $table->boolean('show_mobile_public')->default(false)->after('donor_photo_path');
            }
            if (! Schema::hasColumn('payments', 'show_photo_public')) {
                $table->boolean('show_photo_public')->default(false)->after('show_mobile_public');
            }
            if (! Schema::hasColumn('payments', 'show_on_donor_list')) {
                $table->boolean('show_on_donor_list')->default(true)->after('show_photo_public');
            }
            if (! Schema::hasColumn('payments', 'donated_on')) {
                $table->date('donated_on')->nullable()->after('paid_at');
            }
            if (! Schema::hasColumn('payments', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $cols = [
                'source',
                'donor_name',
                'donor_mobile',
                'donor_photo_path',
                'show_mobile_public',
                'show_photo_public',
                'show_on_donor_list',
                'donated_on',
                'deleted_at',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('payments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
