<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyControlPanelDiary extends Model
{
    protected $table = 'b0433_diary';

    protected $fillable = ['attachment_ref', 'cost_impact', 'public_flag', 'next_step', 'diary_note', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
