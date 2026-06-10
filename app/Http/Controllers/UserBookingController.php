<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class UserBookingController extends Controller
{
    public function index(Request $request)
    {
        $participantsCount = $request->input('participants_count');

        $query = Booking::with(['room', 'user'])->where('user_id', $request->user()->id)->orderBy('start_time', 'desc');

        if ($request->filled('date')) {
            $date = Carbon::parse($request->date)->format('Y-m-d');
            Log::info('Filtering bookings by date: '.$date);
            $query->whereDate('start_time', $date);
        }

        $booking = $query->paginate(10);

        $rooms = Room::query()
                    ->when($participantsCount, function ($query) use ($participantsCount) {
                        $query->where('capacity', '>=', $participantsCount);
                    })->get();

        return Inertia::render('booking/UserBooking', [
            'bookings' => $booking,
            'rooms' => $rooms,
            'filters' => $request->only(['date', 'participants_count']),
        ]);
    }
}
