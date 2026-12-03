<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesClinicParty extends Model
{
    protected $table = 'b0325_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'reference_code', 'window_start'];

    protected $casts = ['next_visit' => 'date', 'window_start' => 'datetime'];
}
