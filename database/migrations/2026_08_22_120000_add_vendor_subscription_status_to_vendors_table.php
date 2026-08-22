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
        Schema::table('vendors', function (Blueprint $table) {
            $table->enum('status', ['pending', 'active', 'suspended', 'withdrawn'])
                ->default('pending')
                ->after('description');

            $table->enum('payment_status', ['unpaid', 'paid', 'overdue'])
                ->default('unpaid')
                ->after('status');

            $table->boolean('is_active')->default(false)->change();
            $table->timestamp('subscription_starts_at')->nullable()->after('approved_at');
            $table->timestamp('subscription_ends_at')->nullable()->after('subscription_starts_at');
            $table->timestamp('suspended_at')->nullable()->after('subscription_ends_at');
            $table->text('suspension_reason')->nullable()->after('suspended_at');
            $table->timestamp('withdrawn_at')->nullable()->after('suspension_reason');
            $table->text('withdrawal_reason')->nullable()->after('withdrawn_at');
            $table->softDeletes()->after('withdrawal_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'payment_status',
                'subscription_starts_at',
                'subscription_ends_at',
                'suspended_at',
                'suspension_reason',
                'withdrawn_at',
                'withdrawal_reason',
            ]);
            $table->dropSoftDeletes();
        });
    }
};
