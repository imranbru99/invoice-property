<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePropertyCrew extends Model
{
    protected $table = 'b0411_crew';

    protected $fillable = ['phone_no', 'hours_week', 'station_name', 'skill_name', 'crew_note', 'language_name'];

    protected $casts = [];
}
