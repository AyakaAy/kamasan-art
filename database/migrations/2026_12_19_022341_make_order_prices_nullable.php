
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('unit_price')->nullable()->change();
            $table->unsignedBigInteger('total_amount')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('unit_price')->nullable(false)->change();
            $table->unsignedBigInteger('total_amount')->nullable(false)->change();
        });
    }
};
