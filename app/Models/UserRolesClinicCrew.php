<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesClinicCrew extends Model
{
    protected $table = 'b0325_crew';

    protected $fillable = ['emergency_name', 'shift_name', 'hired_on', 'hours_week', 'review_on', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
