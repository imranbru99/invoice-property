<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePropertyDiary extends Model
{
    protected $table = 'b0411_diary';

    protected $fillable = ['attachment_ref', 'public_flag', 'diary_note', 'follow_up_on', 'closed_flag', 'severity'];

    protected $casts = ['public_flag' => 'boolean', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
