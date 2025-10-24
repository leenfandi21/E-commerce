<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'category_id',
          'brand_id',
           'name',
           'image',
          'slug',
           'description',
           'price',
          'is_active',
            'is_feature',
           'is_stock',
          'on_sale'
    ];
     /**
      * Get the user that owns the Product
      *
      * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
      */
     public function category()
     {
         return $this->belongsTo(Category::class);
     }

     /**
      * Get the user that owns the Product
      *
      * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
      */
     public function brand()
     {
         return $this->belongsTo(Brand::class);
     }
     /**
      * Get all of the item for the Product
      *
      * @return \Illuminate\Database\Eloquent\Relations\HasMany
      */
     public function orderitem()
     {
         return $this->hasMany(OrderItem::class);
     }
}
