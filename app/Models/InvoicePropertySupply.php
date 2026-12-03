<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePropertySupply extends Model
{
    protected $table = 'b0411_supply';

    protected $fillable = ['contact_name', 'min_order', 'contract_until', 'warehouse_name', 'supply_note', 'last_cost'];

    protected $casts = ['contract_until' => 'date', 'last_cost' => 'decimal:2'];
}
