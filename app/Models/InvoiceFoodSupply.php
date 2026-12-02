<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceFoodSupply extends Model
{
    protected $table = 'b0137_supply';

    protected $fillable = ['supplier_name', 'next_delivery', 'contact_name', 'quality_ok', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
