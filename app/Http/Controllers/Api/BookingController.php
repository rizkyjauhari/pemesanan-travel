<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TravelRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar pesanan milik user yang sedang login (Riwayat)
     */
    public function index()
    {
        // Mengambil data booking milik user yang sedang login beserta detail rutenya
        $myBookings = Booking::with('travelRoute')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat pesanan berhasil diambil',
            'data' => $myBookings
        ], 200);
    }

    /**
     * Menyimpan data pemesanan baru (Pesan Tiket)
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Gunakan Validator agar respon error berupa JSON, bukan HTML)
        $validator = Validator::make($request->all(), [
            'travel_route_id' => 'required|exists:travel_routes,id',
            'nama_penumpang'  => 'required|string',
            'nomor_kursi'     => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        // 2. Cek kapasitas rute
        $route = TravelRoute::find($request->travel_route_id);
        if ($route->kapasitas <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Maaf, rute ini sudah penuh'
            ], 400);
        }

        // 3. Simpan Booking
        $booking = Booking::create([
            'user_id'         => auth()->id(), // Diambil dari Token JWT
            'travel_route_id' => $request->travel_route_id,
            'nama_penumpang'  => $request->nama_penumpang,
            'nomor_kursi'     => $request->nomor_kursi,
            'status'          => 'pending',
        ]);

        // 4. AUTO-UPDATE: Kurangi kapasitas kursi di tabel travel_routes
        $route->decrement('kapasitas');

        // 5. Kembalikan respons JSON
        return response()->json([
            'status'  => 'success',
            'message' => 'Tiket berhasil dipesan dan kapasitas diperbarui',
            'data'    => $booking->load('travelRoute')
        ], 201);
    }
}