<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Shared hosting / MariaDB: drop FK, alter nullable, re-add FK
        try {
            DB::statement('ALTER TABLE payments DROP FOREIGN KEY payments_user_id_foreign');
        } catch (\Throwable $e) {
            // ignore if name differs
        }

        DB::statement('ALTER TABLE payments MODIFY user_id BIGINT UNSIGNED NULL');

        try {
            DB::statement('ALTER TABLE payments ADD CONSTRAINT payments_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL');
        } catch (\Throwable $e) {
            // ignore if already present
        }
    }

    public function down(): void
    {
        // no-op for safety
    }
};
