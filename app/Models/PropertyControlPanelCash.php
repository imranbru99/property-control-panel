<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyControlPanelCash extends Model
{
    protected $table = 'b0433_cash';

    protected $fillable = ['reference_code', 'chase_on', 'money_note', 'tax_amount', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
