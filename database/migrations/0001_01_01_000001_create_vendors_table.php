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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();

            // Informations du vendeur
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->default('Côte d\'Ivoire');

            // Images
            $table->string('logo')->nullable();
            $table->string('store_banner')->nullable();

            // Description
            $table->text('description')->nullable();

            // Statut
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('approved_at')->nullable();

            // Configuration
            $table->decimal('commission_rate', 5, 2)->default(10.00);
            $table->json('settings')->nullable();

            // Informations bancaires
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_iban')->nullable();
            $table->string('bank_bic')->nullable();

            // Audit (sans contrainte de clé étrangère pour éviter les dépendances circulaires)
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('last_activity_at')->nullable();

            $table->timestamps();

            // Index
            $table->index(['is_active', 'is_verified']);
            $table->index('slug');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
