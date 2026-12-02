<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorShare extends Model
{
    protected $table = 'vendor_shares';

    protected $fillable = ['vendor', 'order_no', 'visible', 'updated_on'];

    protected $casts = ['visible' => 'boolean', 'updated_on' => 'date'];
}
