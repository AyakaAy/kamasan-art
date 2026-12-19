<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            // Relasi ke pesanan
            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            // Admin yang mengubah status
            // NULL jika perubahan dilakukan otomatis oleh sistem
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            // Status pesanan
            $table->enum('status', [
                'pending_confirmation',
                'confirmed',
                'processing',
                'shipped',
                'completed',
                'cancelled'
            ]);

            // Catatan perubahan status
            $table->text('note')->nullable();

            // Waktu perubahan status
            $table->timestamp('created_at')->useCurrent();

            // Index
            $table->index('order_id');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
