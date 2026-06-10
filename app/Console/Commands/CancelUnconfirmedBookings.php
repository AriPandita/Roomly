<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CancelUnconfirmedBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cancel-unconfirmed-bookings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        $bookings = Booking::where('status', 'booked')
                            ->where('start_time', '<=', $now->addMinutes(15))
                            ->whereColumn('created_at', '<=', DB::raw('start_time - interval 15 minute'))
                            ->get();

        foreach ($bookings as $booking) {
            $booking->status = 'cancelled';
            $booking->save();
        }

        $this->info('Unconfirmed bookings have been cancelled.');
    }
}
