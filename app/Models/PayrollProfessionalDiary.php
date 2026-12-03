<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollProfessionalDiary extends Model
{
    protected $table = 'b0614_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'witness_name', 'happened_on', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
