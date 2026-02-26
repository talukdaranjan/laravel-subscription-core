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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            // Billing-ready
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency')->default('INR');

            $table->integer('invoice_period')->default(1);
            $table->enum('invoice_interval', ['day', 'month', 'year'])->default('month');

            // Trial support
            $table->integer('trial_period')->default(0);
            $table->enum('trial_interval', ['day', 'month'])->default('day');

            // Grace period
            $table->integer('grace_period')->default(0);
            $table->enum('grace_interval', ['day', 'month'])->default('day');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
