<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pos_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');

            $table->string('transaction_number')->unique();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->decimal('amount_paid', 10, 2);
            $table->decimal('change', 10, 2)->default(0);

            $table->enum('payment_method', ['cash', 'orange_money', 'mtn_money', 'wave', 'card'])->default('cash');
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('paid');

            $table->json('items')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['pos_session_id', 'vendor_id']);
            $table->index('transaction_number');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_transactions');
    }
};
