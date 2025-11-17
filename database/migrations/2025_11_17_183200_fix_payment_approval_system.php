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
        // Fix payment_transactions table
        Schema::table('payment_transactions', function (Blueprint $table) {
            // Fix transaction_reference to be string instead of bigInteger
            $table->string('transaction_reference')->nullable()->change();
            
            // Add approval-specific fields
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            $table->unsignedBigInteger('approved_by')->nullable()->after('approval_status');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejection_reason')->nullable()->after('approved_at');
            
            // Add indexes for better performance
            $table->index(['approval_status', 'status']);
            $table->index('approved_by');
            $table->index('approved_at');
            
            // Add foreign key constraint
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });

        // Update user_subscriptions table to have better status consistency
        Schema::table('user_subscriptions', function (Blueprint $table) {
            // Update status enum to be more consistent
            $table->enum('status', ['pending', 'active', 'cancelled', 'expired'])->default('pending')->change();
            
            // Add approval status if it doesn't exist
            if (!Schema::hasColumn('user_subscriptions', 'payment_approval_status')) {
                $table->enum('payment_approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            }
            
            // Update payment_status field for consistency
            if (!Schema::hasColumn('user_subscriptions', 'payment_status')) {
                $table->enum('payment_status', ['pending', 'approved', 'rejected'])->default('pending')->after('payment_approval_status');
            }
            
            // Add indexes
            $table->index(['payment_approval_status', 'status']);
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropIndex(['approval_status', 'status']);
            $table->dropIndex(['approved_by']);
            $table->dropIndex(['approved_at']);
            
            $table->dropColumn([
                'approval_status',
                'approved_by', 
                'approved_at',
                'rejection_reason'
            ]);
            
            // Revert transaction_reference to bigInteger (though this might fail if data exists)
            try {
                $table->bigInteger('transaction_reference')->nullable()->change();
            } catch (\Exception $e) {
                // If can't revert, leave as string
            }
        });

        Schema::table('user_subscriptions', function (Blueprint $table) {
            // We won't revert the status enum in down() to avoid data loss
            // Just drop the new approval columns if they were added
            if (Schema::hasColumn('user_subscriptions', 'payment_approval_status')) {
                $table->dropIndex(['payment_approval_status', 'status']);
                $table->dropColumn('payment_approval_status');
            }
            
            if (Schema::hasColumn('user_subscriptions', 'payment_status')) {
                $table->dropIndex(['payment_status']);
                // Keep payment_status as it's already in the original schema
            }
        });
    }
};