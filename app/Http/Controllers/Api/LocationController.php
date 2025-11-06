<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        return response()->json(Location::all());
    }

    public function store(Request $r)
    {
        $data = $r->validate([
                        'kode_lokasi' => 'required|string|max:100',
            'nama_lokasi' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $loc = Location::create($data);
        return response()->json($loc, 201);
    }

    public function show(Location $location)
    {
        return response()->json($location);
    }

   public function update(Request $r, Location $location)
{
    $data = $r->validate([
        'kode_lokasi' => 'sometimes|required|string|max:100',
        'nama_lokasi' => 'sometimes|required|string|max:100',
        'keterangan' => 'nullable|string',
    ]);

    $location->update($data);
    return response()->json($location);
}


    public function destroy(Location $location)
    {
        $location->delete();
        return response()->json(null, 204);
    }
}
