<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fund_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('serial_no')->unique();
            $table->date('spent_on');
            $table->string('purpose');
            $table->unsignedInteger('amount');
            $table->string('project_slug', 60)->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fund_expenses');
    }
};
