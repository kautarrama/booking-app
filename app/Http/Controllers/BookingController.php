<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request)
    {
        $userId = Auth::id() ?? 1;
        $unitId = $request->validated('unit_id');

        $booking = Booking::processBooking($unitId, $userId);

        if (!$booking) {
            return \response()->json([
                'success' => false,
                'message' => 'Unit baru saja dibooking orang lain'
            ]);
        }

        return \response()->json([
            'success' => true,
            'message' => 'Booking berhasil',
            'data' => $booking
        ]);
    }
}
