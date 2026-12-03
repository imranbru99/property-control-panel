<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyControlPanelRecord extends Model
{
    protected $table = 'b0433_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'keys_ready', 'agent_name', 'sequence_no'];

    protected $casts = ['available_on' => 'date', 'keys_ready' => 'boolean'];
}
