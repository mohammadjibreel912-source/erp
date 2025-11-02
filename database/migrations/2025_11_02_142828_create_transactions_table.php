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
        Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->string('reference_type'); // Sale, Purchase, Invoice
    $table->foreignId('reference_id');
    $table->decimal('debit', 10, 2)->default(0);
    $table->decimal('credit', 10, 2)->default(0);
    $table->date('date');
    $table->string('description')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
