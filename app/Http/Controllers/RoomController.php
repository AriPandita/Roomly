<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('created_at', 'desc')->paginate(10);

        return Inertia::render('room/Room', [
            'rooms' => $rooms,
        ]);
    }

    public function post(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'capacity' => 'required|integer|min:1',
                'location' => 'required|string|max:255',
            ]);

            $room = Room::create($validated);

            $url = route('scan.qr', $room->id);

            $fileName = 'qrcodes/room_'.$room->id.'.svg';

            Storage::disk('public')->put(
                $fileName,
                QrCode::format('svg')->size(300)->generate($url)
            );

            $room->update(['qr_path' => $fileName]);

            return redirect()->route('room.index')
                ->with('success', 'Room created successfully!');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'general' => 'Failed to create room: '.$e->getMessage(),
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $room = Room::findOrFail($id);

            if ($request->has('generate_qr') && $request->boolean('generate_qr') === true) {
                if (!$room->qr_path) {
                    $url = route('scan.qr', $room->id);
                    $fileName = 'qrcodes/room_'.$room->id.'.svg';

                    Storage::disk('public')->put(
                        $fileName,
                        QrCode::format('svg')->size(300)->generate($url)
                    );

                    $room->update(['qr_path' => $fileName]);
                }

                return redirect()->route('room.index')
                    ->with('success', 'QR code generated successfully!');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'capacity' => 'required|integer|min:1',
                'location' => 'required|string|max:255',
            ]);

            $room->update($validated);

            return redirect()->route('room.index')
                ->with('success', 'Room updated successfully!');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'general' => 'Failed to update room: '.$e->getMessage(),
            ]);
        }
    }

    public function scanQR($roomId)
    {
        $now = Carbon::now();

        $booking = Booking::where('room_id', $roomId)
            ->where('status', 'booked')
            ->where('start_time', '>=', $now->subMinutes(15))
            ->orderBy('start_time', 'asc')
            ->first();

        if (!$booking) {
            return redirect()->route('user-booking.index')->with('error', 'No upcoming booking found for this room.');
        }

        return redirect()->to('/user-booking?confirm_id='.$booking->id);
    }

    public function delete($id)
    {
        try {
            $room = Room::findOrFail($id);
            $room->delete();

            return redirect()->route('room.index')
                ->with('success', 'Room deleted successfully!');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'general' => 'Failed to delete room: '.$e->getMessage(),
            ]);
        }
    }
}
