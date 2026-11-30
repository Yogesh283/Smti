<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smriti_donations', function (Blueprint $table) {
            $table->id();
            $table->string('departed_name');
            $table->string('donor_name');
            $table->string('donor_photo_path')->nullable();
            $table->string('kind', 20)->default('cash'); // cash|item
            $table->unsignedInteger('amount')->nullable();
            $table->string('item_name')->nullable();
            $table->text('item_detail')->nullable();
            $table->unsignedInteger('item_estimated_value')->nullable();
            $table->string('item_photo_path')->nullable();
            $table->string('project_slug', 60)->nullable();
            $table->string('receipt_no', 40)->nullable()->index();
            $table->text('description')->nullable();
            $table->date('donated_on')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smriti_donations');
    }
};
