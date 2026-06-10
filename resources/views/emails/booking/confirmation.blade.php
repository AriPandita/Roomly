@component('mail::message')
# Booking Created

Hi {{ $booking->user->name }},

You have successfully created a booking for:

- **Room:** {{ $booking->room->name }}
- **Date:** {{ \Carbon\Carbon::parse($booking->start_time)->format('Y-m-d') }}
- **Time:** {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}

@if ($booking->status === 'cancelled')
    This booking has been **cancelled**. You cannot confirm it anymore.
@else
    Please confirm your booking no later than **15 minutes before the meeting starts**.

    @component('mail::button', ['url' => $url])
    Confirm My Booking
    @endcomponent  
@endif

Thanks,  
{{ config('app.name') }}
@endcomponent
