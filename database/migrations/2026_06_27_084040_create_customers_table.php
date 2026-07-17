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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('insurance_id')->nullable();
            $table->string('name')->nullable();
            $table->date('birth')->nullable();
            $table->string('gender')->nullable();
            $table->date('receipt_date')->nullable();
            $table->integer('receipt_number')->nullable();
            $table->integer('payment')->nullable();
            $table->integer('month_payment')->nullable();
            $table->date('expired_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
