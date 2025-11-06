<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductLocation;
use App\Models\Product;
use App\Models\Location;

class ProductLocationController extends Controller
{
    // list pivots
    public function index(){
        return response()->json(ProductLocation::with(['product','location'])->get());
    }

    // attach product to location (create pivot)
    public function store(Request $r){
        $data = $r->validate([
            'product_id'=>'required|exists:products,id',
            'location_id'=>'required|exists:locations,id',
            'stok'=>'nullable|integer',
        ]);
        $pl = ProductLocation::updateOrCreate(
            ['product_id'=>$data['product_id'],'location_id'=>$data['location_id']],
            ['stok'=>$data['stok'] ?? 0]
        );
        return response()->json($pl,201);
    }

    public function show(ProductLocation $productLocation){
        return response()->json($productLocation->load(['product','location']));
    }

    public function update(Request $r, ProductLocation $productLocation){
        $data = $r->validate(['stok'=>'required|integer']);
        $productLocation->update($data);
        return response()->json($productLocation);
    }

    public function destroy(ProductLocation $productLocation){
        $productLocation->delete();
        return response()->json(null,204);
    }
}
