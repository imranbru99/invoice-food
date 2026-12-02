<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceFoodDiary extends Model
{
    protected $table = 'b0137_diary';

    protected $fillable = ['entry_title', 'severity', 'attachment_ref', 'minutes_spent', 'cost_impact', 'public_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
