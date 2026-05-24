<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop existing table to remove old data, then recreate with the desired schema
        if (Schema::hasTable('bank_accounts')) {
            Schema::drop('bank_accounts');
        }

        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('account_number')->unique();
            $table->string('email')->unique();
            $table->string('phone');
            $table->decimal('balance', 15, 2)->default(0);
            $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
