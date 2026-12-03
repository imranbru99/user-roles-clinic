<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesClinicCash extends Model
{
    protected $table = 'b0325_cash';

    protected $fillable = ['reference_code', 'currency_code', 'approved_flag', 'issued_on', 'net_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'net_amount' => 'decimal:2'];
}
