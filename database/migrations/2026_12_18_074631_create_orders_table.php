<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi produk
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            // Kode dan snapshot produk
            $table->string('order_code', 50)->unique();
            $table->string('product_name', 255);

            // Informasi pelanggan
            $table->string('customer_name', 150);
            $table->string('whatsapp', 25);

            // Alamat pelanggan
            $table->string('province_code', 20);
            $table->string('province_name', 100);

            $table->string('regency_code', 20);
            $table->string('regency_name', 100);

            $table->string('district_code', 20);
            $table->string('district_name', 100);

            $table->text('address_detail');
            $table->string('postal_code', 10)->nullable();

            // Detail pesanan
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('unit_price');

            // Snapshot tipe pemesanan
            $table->enum('order_type', [
                'ready_stock',
                'pre_order'
            ]);

            // Pengiriman
            $table->enum('shipping_method', [
                'pickup',
                'courier',
                'studio_delivery'
            ]);

            $table->unsignedBigInteger('shipping_cost')->default(0);

            // Catatan pelanggan
            $table->text('notes')->nullable();

            // Status pembayaran
            $table->enum('payment_status', [
                'pending',
                'partially_paid',
                'paid',
                'rejected',
                'refunded'
            ])->default('pending');

            // Status pesanan
            $table->enum('order_status', [
                'pending_confirmation',
                'confirmed',
                'processing',
                'shipped',
                'completed',
                'cancelled'
            ])->default('pending_confirmation');

            // Informasi DP Pre-Order
            $table->unsignedBigInteger('dp_amount')->default(0);

            // Total harga termasuk biaya pengiriman
            $table->unsignedBigInteger('total_amount');

            // Mencegah pengurangan stok berulang
            $table->timestamp('stock_deducted_at')->nullable();

            $table->timestamps();

            // Index
            $table->index('product_id');
            $table->index('whatsapp');
            $table->index('payment_status');
            $table->index('order_status');
            $table->index('created_at');
        });

            DB::statement("
            ALTER TABLE orders
            ADD CONSTRAINT chk_orders_quantity
            CHECK (quantity > 0)
        ");
    }


    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
