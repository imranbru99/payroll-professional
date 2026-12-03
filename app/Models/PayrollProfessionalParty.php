<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollProfessionalParty extends Model
{
    protected $table = 'b0614_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'priority_band', 'quantity_count', 'sequence_no'];

    protected $casts = [];
}
