<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = ['nama_produk','kode_produk','kategori','satuan','deskripsi'];

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'product_location')
                    ->withPivot(['id','stok'])
                    ->withTimestamps()
                    ->using(ProductLocation::class);
    }

    public function productLocations()
    {
        return $this->hasMany(ProductLocation::class);
    }

    public function mutations()
    {
        return $this->hasManyThrough(Mutation::class, ProductLocation::class, 'product_id', 'product_location_id', 'id', 'id');
    }
}
