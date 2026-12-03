<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePropertyRecord extends Model
{
    protected $table = 'b0411_record';

    protected $fillable = ['property_code', 'address_line', 'unit_count', 'available_on', 'priority_band', 'quantity_count'];

    protected $casts = ['available_on' => 'date'];
}
