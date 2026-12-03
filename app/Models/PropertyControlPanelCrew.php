<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyControlPanelCrew extends Model
{
    protected $table = 'b0433_crew';

    protected $fillable = ['badge_code', 'crew_note', 'emergency_name', 'hired_on', 'active_crew', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
