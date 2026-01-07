<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TravelRoute;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input sesuai Migration Anda
        $request->validate([
            'travel_route_id' => 'required|exists:travel_routes,id',
            'nama_penumpang'  => 'required|string',
            'nomor_kursi'     => 'required|string',
        ]);

        // 2. Cek apakah rute masih punya kapasitas (Opsional tapi penting)
        $route = TravelRoute::find($request->travel_route_id);
        if ($route->kapasitas <= 0) {
            return response()->json(['message' => 'Maaf, rute ini sudah penuh'], 400);
        }

        // 3. Simpan Booking
        $booking = Booking::create([
            'user_id'         => auth()->id(), // Diambil dari Token JWT login
            'travel_route_id' => $request->travel_route_id,
            'nama_penumpang'  => $request->nama_penumpang,
            'nomor_kursi'     => $request->nomor_kursi,
            'status'          => 'pending',
        ]);

        // 4. Kurangi kapasitas kursi di tabel travel_routes
        $route->decrement('kapasitas');

        // 5. Kembalikan respons JSON (Bukan HTML)
        return response()->json([
            'status'  => 'success',
            'message' => 'Tiket berhasil dipesan',
            'data'    => $booking->load('travelRoute')
        ], 201);
    }
}