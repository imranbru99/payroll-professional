<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollProfessionalCrew extends Model
{
    protected $table = 'b0614_crew';

    protected $fillable = ['crew_name', 'hours_week', 'active_crew', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
