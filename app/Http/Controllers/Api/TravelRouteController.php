<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TravelRoute;
use Illuminate\Http\Request;

class TravelRouteController extends Controller
{
    // Lihat semua rute
    public function index()
    {
        return response()->json(TravelRoute::all(), 200);
    }

    // Tambah rute baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asal' => 'required|string',
            'tujuan' => 'required|string',
            'waktu_keberangkatan' => 'required|date',
            'harga' => 'required|numeric',
            'kapasitas' => 'required|integer',
        ]);

        $route = TravelRoute::create($validated);
        return response()->json(['message' => 'Rute berhasil ditambah', 'data' => $route], 201);
    }

    // Lihat detail satu rute
    public function show($id)
    {
        $route = TravelRoute::find($id);
        if (!$route) return response()->json(['message' => 'Rute tidak ditemukan'], 404);
        return response()->json($route, 200);
    }

    // Update rute
    public function update(Request $request, $id)
    {
        $route = TravelRoute::find($id);
        if (!$route) return response()->json(['message' => 'Rute tidak ditemukan'], 404);

        $route->update($request->all());
        return response()->json(['message' => 'Rute berhasil diperbarui', 'data' => $route], 200);
    }

    // Hapus rute
    public function destroy($id)
    {
        $route = TravelRoute::find($id);
        if (!$route) return response()->json(['message' => 'Rute tidak ditemukan'], 404);

        $route->delete();
        return response()->json(['message' => 'Rute berhasil dihapus'], 200);
    }
}