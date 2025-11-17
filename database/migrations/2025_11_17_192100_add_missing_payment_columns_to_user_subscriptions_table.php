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
        Schema::table('user_subscriptions', function (Blueprint $table) {
            // Add missing payment columns that are needed for payment processing
            // Only add columns that don't already exist
            if (!Schema::hasColumn('user_subscriptions', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('payment_proof');
            }
            if (!Schema::hasColumn('user_subscriptions', 'transaction_reference')) {
                $table->string('transaction_reference')->nullable()->after('payment_method');
            }
            
            // Add indexes for existing columns
            if (Schema::hasColumn('user_subscriptions', 'payment_method')) {
                $table->index('payment_method');
            }
            if (Schema::hasColumn('user_subscriptions', 'transaction_reference')) {
                $table->index('transaction_reference');
            }
            if (Schema::hasColumn('user_subscriptions', 'payment_approval_status')) {
                $table->index('payment_approval_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->dropIndex(['payment_method']);
            $table->dropIndex(['transaction_reference']);
            $table->dropIndex(['payment_approval_status']);
            
            $table->dropColumn(['payment_method', 'transaction_reference', 'payment_approval_status']);
        });
    }
};