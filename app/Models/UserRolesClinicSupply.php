<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesClinicSupply extends Model
{
    protected $table = 'b0325_supply';

    protected $fillable = ['sku_code', 'lead_days', 'contract_until', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
