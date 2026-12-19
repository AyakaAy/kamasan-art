<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relasi kategori
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            // Informasi produk
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->text('description')->nullable();

            // Gambar produk
            $table->string('image', 255)->nullable();
            $table->string('image_secondary', 255)->nullable();

            // Spesifikasi produk
            $table->string('size', 100)->nullable();
            $table->string('material', 150)->nullable();

            // Harga dan tipe pemesanan
            $table->unsignedBigInteger('price');

            $table->enum('order_type', [
                'ready_stock',
                'pre_order'
            ]);

            // Stok
            $table->unsignedInteger('stock')->nullable();

            // Pengaturan tampilan
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('category_id');
            $table->index('order_type');
            $table->index('is_active');
        });

        // Constraint stok
        DB::statement("
            ALTER TABLE products
            ADD CONSTRAINT chk_products_stock
            CHECK (
                (order_type = 'ready_stock' AND stock IS NOT NULL)
                OR
                (order_type = 'pre_order' AND stock IS NULL)
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
