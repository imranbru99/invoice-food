<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceFoodCash extends Model
{
    protected $table = 'b0137_cash';

    protected $fillable = ['money_title', 'tax_amount', 'paid_amount', 'money_state', 'reference_code', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
