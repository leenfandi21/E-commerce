<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
      'user_id',
      'grand_total',
       'payment_method',
       'payment_status',
       'status',
       'currency',
       'shipping_amout',
       'shipping_method',
       'notes'
    ];

    /**
     * Get the user that owns the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Get all of the orderitem for the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orderitem()
    {
        return $this->hasMany(OrderItem::class);
    }
}
