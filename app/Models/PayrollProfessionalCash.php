<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollProfessionalCash extends Model
{
    protected $table = 'b0614_cash';

    protected $fillable = ['money_title', 'tax_amount', 'method_name', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
