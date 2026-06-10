<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function list(Request $request)
    {
        $query = Booking::with(['user', 'room'])->orderBy('start_time', 'desc');

        if ($request->filled('date')) {
            $date = Carbon::parse($request->date)->format('Y-m-d');
            $query->whereDate('start_time', $date);
        }

        $booking = $query->paginate(10);
        $rooms = Room::all();

        $stats = [
            'totalRooms' => Room::count(),
            'usedRooms' => Booking::whereDate('start_time', today())
                            ->where('status', '!=', 'cancelled')
                            ->count(),
            'checkedIn' => Booking::whereDate('start_time', today())
                            ->where('status', 'checked_in')
                            ->count(),
            'cancelled' => Booking::whereDate('start_time', today())
                            ->where('status', 'cancelled')
                            ->count(),
        ];

        return Inertia::render('Dashboard', [
            'bookings' => $booking,
            'rooms' => $rooms,
            'filters' => $request->only(['date', 'participants_count']),
            'stats' => $stats,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'participants_count' => 'required|integer|min:1',
            'participants' => 'required|string',
            'meeting_name' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $data['start_time'] = date('Y-m-d H:i:s', strtotime($request->start_time));
        $data['end_time'] = date('Y-m-d H:i:s', strtotime($request->end_time));

        $overlap = Booking::where('room_id', $request->room_id)
                            ->whereIn('status', ['booked', 'checked_in'])
                            ->where(function ($query) use ($data) {
                                $query->where('start_time', '<', $data['end_time'])
                                    ->where('end_time', '>', $data['start_time']);
                            })
                            ->exists();

        if ($overlap) {
            return back()->withErrors([
                'room_id' => 'This room is already booked for the selected time range.',
            ])->withInput();
        }

        $data['user_id'] = Auth::id();

        if (Carbon::parse($data['start_time'])->diffInMinutes(Carbon::now(), false) >= -15) {
            $data['status'] = 'checked_in';
        } else {
            $data['status'] = 'booked';
        }

        $booking = Booking::create($data);

        $url = url('/user-booking?confirm_id='.$booking->id);

        Mail::to(Auth::user()->email)->send(
            new BookingConfirmationMail($booking, $url)
        );

        return back()->with('success', 'Booking created!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'participants_count' => 'required|integer|min:1',
            'participants' => 'nullable|string',
            'meeting_name' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:booked,cancelled,checked_in',
        ]);

        $booking = Booking::findOrFail($id);

        $data['start_time'] = date('Y-m-d H:i:s', strtotime($request->start_time));
        $data['end_time'] = date('Y-m-d H:i:s', strtotime($request->end_time));

        $overlap = Booking::where('room_id', $request->room_id)
                            ->where('id', '!=', $booking->id)
                            ->whereIn('status', ['booked', 'checked_in'])
                            ->where(function ($query) use ($data) {
                                $query->where('start_time', '<', $data['end_time'])
                                    ->where('end_time', '>', $data['start_time']);
                            })
                            ->exists();

        if ($overlap) {
            return back()->withErrors([
                'room_id' => 'This room is already booked for the selected time range.',
            ])->withInput();
        }

        if (Carbon::parse($data['start_time'])->diffInMinutes(Carbon::now(), false) >= -15) {
            $data['status'] = 'checked_in';
        }

        $booking->update($data);

        if ($booking->status === 'booked') {
            $url = url('/user-booking?confirm_id='.$booking->id);

            Mail::to($booking->user->email)->send(
                new BookingConfirmationMail($booking, $url)
            );
        }

        return back()->with('success', 'Booking updated!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:checked_in,cancelled',
        ]);

        try {
            $booking = Booking::findOrFail($id);

            if ($booking->status === 'cancelled' && $request->status === 'checked_in') {
                return redirect()->back()->with('error', 'This booking has been cancelled and cannot be confirmed.');
            }

            $booking->status = $request->status;
            $booking->save();

            return redirect()->back()->with('success', "Booking status updated to {$request->status}.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update booking: '.$e->getMessage());
        }
    }
}
