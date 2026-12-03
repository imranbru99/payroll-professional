<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollProfessionalRecord extends Model
{
    protected $table = 'b0614_record';

    protected $fillable = ['pay_period', 'worker_name', 'deduction_amt', 'opened_on', 'balance_due', 'source_name'];

    protected $casts = ['deduction_amt' => 'decimal:2', 'opened_on' => 'date', 'balance_due' => 'decimal:2'];
}
