<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyControlPanelSupply extends Model
{
    protected $table = 'b0433_supply';

    protected $fillable = ['contact_name', 'min_order', 'contract_until', 'quality_ok', 'warehouse_name', 'next_delivery'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean', 'next_delivery' => 'date'];
}
