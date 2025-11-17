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
        Schema::table('users', function (Blueprint $table) {
            // Drop the existing enum constraint and recreate it with instructor role
            $table->dropColumn('role');
            $table->enum('role', ['customer', 'staff', 'manager', 'admin', 'instructor'])->default('customer')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
            $table->enum('role', ['customer', 'staff', 'manager', 'admin'])->default('customer')->after('email');
        });
    }
};