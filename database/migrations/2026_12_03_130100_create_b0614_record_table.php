<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0614_record', function (Blueprint $table) {
            $table->id();
            $table->string('pay_period');
            $table->string('worker_name');
            $table->decimal('deduction_amt', 12, 2)->default(0);
            $table->date('opened_on')->nullable();
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0614_record');
    }
};
