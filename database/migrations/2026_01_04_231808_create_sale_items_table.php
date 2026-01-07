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
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();

            $table->enum('category', ['product','part','device']);
            $table->unsignedBigInteger('code_id')->nullable();

            $table->string('product_name')->nullable();
            $table->string('part_name')->nullable();
            $table->text('description')->nullable();
            
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('imei')->nullable();

            $table->integer('qty')->default(1);
            $table->decimal('price', 10, 2);
            $table->decimal('total', 12, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
