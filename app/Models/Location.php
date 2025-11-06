<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['kode_lokasi','nama_lokasi','keterangan'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_location')
                    ->withPivot(['id','stok'])
                    ->withTimestamps()
                    ->using(ProductLocation::class);
    }

    public function productLocations()
    {
        return $this->hasMany(ProductLocation::class);
    }
}

