<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0614_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('method_name');
            $table->boolean('receipt_sent')->default(false);
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->text('money_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0614_cash');
    }
};
