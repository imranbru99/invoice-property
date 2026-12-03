<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePropertyCash extends Model
{
    protected $table = 'b0411_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'money_note', 'net_amount', 'tax_amount', 'money_state'];

    protected $casts = ['receipt_sent' => 'boolean', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
