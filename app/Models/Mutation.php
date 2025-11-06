<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mutation extends Model
{
    protected $fillable = ['tanggal','jenis_mutasi','jumlah','keterangan','user_id','product_location_id'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function productLocation() { return $this->belongsTo(ProductLocation::class, 'product_location_id'); }
}
