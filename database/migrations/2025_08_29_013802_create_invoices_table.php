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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_id', 20);
            $table->string('invoice_content');
            $table->date('invoice_date');
            $table->date('invoice_due_date');
            $table->integer('invoice_amount');
            $table->boolean('ppn')->default(0);
            $table->boolean('pph23')->default(0);
            $table->string('invoice_status', 20);
            $table->string('customer_id', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
