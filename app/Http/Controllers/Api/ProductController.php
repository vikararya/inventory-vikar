<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource; // optional

class ProductController extends Controller
{
    public function index(){ return response()->json(Product::all()); }
    public function store(Request $r){
        $data = $r->validate([
            'nama_produk'=>'required',
            'kode_produk'=>'required|unique:products,kode_produk',
            'kategori'=>'nullable',
            'satuan'=>'nullable',
            'deskripsi'=>'nullable',
        ]);
        $p = Product::create($data);
        return response()->json($p,201);
    }
    public function show(Product $product){ return response()->json($product); }
    public function update(Request $r, Product $product){
        $data = $r->validate([
            'nama_produk'=>'sometimes|required',
            'kode_produk'=>"sometimes|required|unique:products,kode_produk,{$product->id}",
            'kategori'=>'nullable',
            'satuan'=>'nullable',
            'deskripsi'=>'nullable',
        ]);
        $product->update($data);
        return response()->json($product);
    }
    public function destroy(Product $product){ $product->delete(); return response()->json(null,204); }

    // history mutasi untuk produk (semua lokasi)
    public function mutations(Product $product){
        $mutations = $product->mutations()->with(['user','productLocation.location','productLocation.product'])->orderByDesc('tanggal')->get();
        return response()->json($mutations);
    }
}

