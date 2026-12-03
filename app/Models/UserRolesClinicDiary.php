<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesClinicDiary extends Model
{
    protected $table = 'b0325_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_at', 'closed_flag', 'minutes_spent', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
