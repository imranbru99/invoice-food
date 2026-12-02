<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceFoodCrew extends Model
{
    protected $table = 'b0137_crew';

    protected $fillable = ['crew_name', 'hired_on', 'station_name', 'review_on', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
