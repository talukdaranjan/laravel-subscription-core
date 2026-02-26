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
        Schema::create('plan_features', function (Blueprint $table) {
            $table->id();

            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();

            $table->string('key');     // internal use
            $table->string('label');   // UI
            $table->string('slug');    // auto

            $table->string('value');

            // Reset support (monthly token logic)
            $table->integer('reset_period')->nullable();
            $table->enum('reset_interval', ['day', 'month'])->nullable();

            $table->timestamps();

            $table->unique(['plan_id', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_features');
    }
};
