<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePropertyParty extends Model
{
    protected $table = 'b0411_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'priority_band', 'location_name', 'sequence_no'];

    protected $casts = ['since_on' => 'date'];
}
