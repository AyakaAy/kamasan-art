<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('price')->nullable()->change();

            $table->unsignedBigInteger('min_price')->nullable()->after('price');
            $table->unsignedBigInteger('max_price')->nullable()->after('min_price');
        });

        DB::statement("
            ALTER TABLE products
            ADD CONSTRAINT chk_products_price_scheme
            CHECK (
                (
                    price IS NOT NULL
                    AND min_price IS NULL
                    AND max_price IS NULL
                )
                OR
                (
                    price IS NULL
                    AND min_price IS NOT NULL
                    AND max_price IS NOT NULL
                    AND min_price <= max_price
                )
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE products
            DROP CHECK chk_products_price_scheme
        ");

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['min_price', 'max_price']);

            $table->unsignedBigInteger('price')->nullable(false)->change();
        });
    }
};
