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
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('brand_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('code',30)->unique();

            $table->string('name',150);

            $table->text('description')->nullable();

            $table->decimal('purchase_price',10,2);

            $table->decimal('sale_price',10,2);

            $table->integer('stock')->default(0);

            $table->integer('minimum_stock')->default(1);

            $table->string('imei',50)->nullable();

            $table->string('storage',30)->nullable();

            $table->string('ram',30)->nullable();

            $table->string('color',50)->nullable();

            $table->integer('warranty_months')->default(0);

            $table->string('image')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
