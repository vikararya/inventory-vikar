<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mutation;
use App\Models\ProductLocation;
use Illuminate\Support\Facades\DB;

class MutationController extends Controller
{
    public function index(){ return response()->json(Mutation::with(['user','productLocation.product','productLocation.location'])->latest()->get()); }

    public function store(Request $r){
        $data = $r->validate([
            'tanggal'=>'required|date',
            'jenis_mutasi'=>'required|in:in,out',
            'jumlah'=>'required|integer|min:1',
            'keterangan'=>'nullable|string',
            'product_location_id'=>'required|exists:product_location,id',
        ]);

        return DB::transaction(function() use ($data, $r) {
            $pl = ProductLocation::lockForUpdate()->findOrFail($data['product_location_id']);

            if ($data['jenis_mutasi'] === 'out' && $pl->stok < $data['jumlah']) {
                return response()->json(['message' => 'Stok tidak mencukupi'], 422);
            }

            // update stok
            $pl->stok = $data['jenis_mutasi'] === 'in' ? $pl->stok + $data['jumlah'] : $pl->stok - $data['jumlah'];
            $pl->save();

            // buat mutasi
            $mutation = Mutation::create([
                'tanggal'=>$data['tanggal'],
                'jenis_mutasi'=>$data['jenis_mutasi'],
                'jumlah'=>$data['jumlah'],
                'keterangan'=>$data['keterangan'] ?? null,
                'user_id'=>$r->user()->id,
                'product_location_id'=>$pl->id,
            ]);

            return response()->json($mutation->load(['user','productLocation.product','productLocation.location']), 201);
        });
    }

    public function show(Mutation $mutation){
        return response()->json($mutation->load(['user','productLocation.product','productLocation.location']));
    }

    // history per user:
    public function historyByUser($userId){
        $mutations = Mutation::with(['productLocation.product','productLocation.location'])->where('user_id',$userId)->orderByDesc('tanggal')->get();
        return response()->json($mutations);
    }

    public function destroy(Mutation $mutation){
    $mutation->delete();
    return response()->json(null, 204);
}
}
