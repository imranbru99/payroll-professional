<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollProfessionalSupply extends Model
{
    protected $table = 'b0614_supply';

    protected $fillable = ['supplier_name', 'preferred', 'contract_until', 'quality_ok', 'tax_number', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
