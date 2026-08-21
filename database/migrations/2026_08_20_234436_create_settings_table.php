<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('type')->default('string'); // string, integer, boolean, json, file
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->json('options')->nullable(); // Pour les select
            $table->integer('order')->default(0);
            $table->boolean('is_public')->default(true);
            $table->timestamps();

            $table->index(['group', 'key']);
            $table->index('is_public');
        });
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
