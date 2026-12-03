<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyControlPanelParty extends Model
{
    protected $table = 'b0433_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'handler_name', 'window_start', 'condition_note'];

    protected $casts = ['since_on' => 'date', 'window_start' => 'datetime'];
}
