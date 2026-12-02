<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceFoodRecord extends Model
{
    protected $table = 'b0137_record';

    protected $fillable = ['invoice_no', 'bill_to', 'issued_on', 'table_code', 'pass_note', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'approved_flag' => 'boolean'];
}
