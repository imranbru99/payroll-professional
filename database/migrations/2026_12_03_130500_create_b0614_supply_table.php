<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0614_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->boolean('preferred')->default(false);
            $table->date('contract_until')->nullable();
            $table->boolean('quality_ok')->default(false);
            $table->string('tax_number');
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0614_supply');
    }
};
