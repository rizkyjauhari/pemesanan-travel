<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TravelRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TravelRouteController extends Controller
{
    /**
     * Menampilkan daftar rute dengan fitur Pencarian & Filter
     */
    public function index(Request $request)
    {
        $query = TravelRoute::query();

        // 1. Filter Kota (Asal & Tujuan)
        if ($request->has('asal')) {
            $query->where('asal', 'like', '%' . $request->asal . '%');
        }
        if ($request->has('tujuan')) {
            $query->where('tujuan', 'like', '%' . $request->tujuan . '%');
        }

        // 2. Filter Tanggal Keberangkatan (Format: YYYY-MM-DD)
        if ($request->has('tanggal')) {
            $query->whereDate('waktu_keberangkatan', $request->tanggal);
        }

        // 3. Urutan Harga (asc = termurah, desc = termahal)
        if ($request->sort_price == 'asc') {
            $query->orderBy('harga', 'asc');
        } elseif ($request->sort_price == 'desc') {
            $query->orderBy('harga', 'desc');
        } else {
            // Urutan default: waktu terdekat
            $query->orderBy('waktu_keberangkatan', 'asc');
        }

        $routes = $query->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data rute berhasil diambil',
            'count' => $routes->count(),
            'data' => $routes
        ], 200);
    }

    /**
     * Menambah rute baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'asal' => 'required|string',
            'tujuan' => 'required|string',
            'waktu_keberangkatan' => 'required|date',
            'harga' => 'required|numeric',
            'kapasitas' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // Menggunakan mass assignment sesuai model $fillable
        $route = TravelRoute::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Rute berhasil ditambahkan',
            'data' => $route
        ], 201);
    }

    /**
     * Menampilkan detail satu rute
     */
    public function show($id)
    {
        $route = TravelRoute::find($id);

        if (!$route) {
            return response()->json([
                'status' => 'error',
                'message' => 'Rute tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $route
        ], 200);
    }

    /**
     * Memperbarui rute
     */
    public function update(Request $request, $id)
    {
        $route = TravelRoute::find($id);

        if (!$route) {
            return response()->json(['message' => 'Rute tidak ditemukan'], 404);
        }

        $route->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Rute berhasil diperbarui',
            'data' => $route
        ], 200);
    }

    /**
     * Menghapus rute
     */
    public function destroy($id)
    {
        $route = TravelRoute::find($id);

        if (!$route) {
            return response()->json(['message' => 'Rute tidak ditemukan'], 404);
        }

        $route->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Rute berhasil dihapus'
        ], 200);
    }
}