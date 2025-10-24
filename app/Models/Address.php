<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    //
    protected $fillable = [
        'order_id',
        'brand_id',
         'name',
        'street_address',
          'city',
         'state',
        'zip_code'
  ];
    
}
