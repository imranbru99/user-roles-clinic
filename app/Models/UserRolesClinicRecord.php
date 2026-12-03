<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesClinicRecord extends Model
{
    protected $table = 'b0325_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'due_on', 'tax_amount', 'approved_flag'];

    protected $casts = ['fee_amount' => 'decimal:2', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
