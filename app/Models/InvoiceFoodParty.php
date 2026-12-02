<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceFoodParty extends Model
{
    protected $table = 'b0137_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'location_name', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
