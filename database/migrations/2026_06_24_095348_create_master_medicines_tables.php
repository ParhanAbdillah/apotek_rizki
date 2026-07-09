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
        // 1. TABEL KATEGORI
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug');
            $table->timestamps();
        });

        // 2. TABEL INDUK OBAT
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code')->unique();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->text('description')->nullable();
            $table->integer('min_stock')->default(10);
            $table->timestamps();
        });

        // 3. TABEL MULTI-SATUAN
        Schema::create('medicine_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade');
            $table->string('unit_name'); // Box, Strip, Tablet
            $table->integer('conversion_factor')->default(1); 
            
            // Harga Jual
            $table->decimal('price_general', 12, 2); // Harga Jual Umum
            $table->decimal('price_medical', 12, 2); // Harga Jual Medis
            
            $table->boolean('is_base_unit')->default(false); 
            $table->timestamps();
        });

        // 4. TABEL BATCH & STOK
        Schema::create('medicine_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade');
            $table->string('batch_number'); 
            $table->date('expired_date'); 
            $table->integer('stock_qty'); 
            $table->decimal('purchase_price', 12, 2); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
   public function down(): void
    {
        Schema::dropIfExists('medicine_batches');
        Schema::dropIfExists('medicine_units');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('categories');
    }
};
