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
        Schema::create('inventory_entries', function (Blueprint $table) {
            $table->id();

            $table->date('purchase_date');

            $table->enum('category', ['product','part','device']);

            // Common
            $table->string('invoice_no')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();

            // Product / Part
            $table->unsignedBigInteger('code_id')->nullable(); // product_code / part_code
            $table->string('item_name')->nullable();

            $table->string('customer_name')->nullable();
            $table->string('mobile')->nullable();

            // Device
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('imei')->nullable();
            $table->unsignedBigInteger('storage_id')->nullable();
            $table->unsignedBigInteger('color_id')->nullable();
            $table->unsignedBigInteger('condition_id')->nullable();

            // Quantity & Price
            $table->integer('qty')->default(1);
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_entries');
    }
};
