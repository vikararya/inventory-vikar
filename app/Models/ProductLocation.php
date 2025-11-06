<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Model;

class ProductLocation extends Model // not Pivot to allow own id & relations
{
    protected $table = 'product_location';
    protected $fillable = ['product_id','location_id','stok'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function mutations()
    {
        return $this->hasMany(Mutation::class, 'product_location_id');
    }
}
