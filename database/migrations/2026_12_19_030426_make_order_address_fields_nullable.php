<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('province_code', 20)->nullable()->change();
            $table->string('province_name', 100)->nullable()->change();

            $table->string('regency_code', 20)->nullable()->change();
            $table->string('regency_name', 100)->nullable()->change();

            $table->string('district_code', 20)->nullable()->change();
            $table->string('district_name', 100)->nullable()->change();

            $table->text('address_detail')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('province_code', 20)->nullable(false)->change();
            $table->string('province_name', 100)->nullable(false)->change();

            $table->string('regency_code', 20)->nullable(false)->change();
            $table->string('regency_name', 100)->nullable(false)->change();

            $table->string('district_code', 20)->nullable(false)->change();
            $table->string('district_name', 100)->nullable(false)->change();

            $table->text('address_detail')->nullable(false)->change();
        });
    }
};
