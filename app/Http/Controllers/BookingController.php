<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index()
    {
        $bookings = Booking::latest()->paginate(10);
        return view('bookings.create', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create()
    {
        return view('bookings.create');
    }

    /**
     * Store a newly created booking in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'customer_name'  => 'required|string|max:255',
    //         'customer_email' => 'required|email',
    //         'booking_date'   => 'required|date',
    //         // 'booking_type'   => 'required|in:Full Day,Half Day,Custom',
    //         'booking_type'   => 'required',
    //         // 'booking_slot'   => 'nullable|in:First Half,Second Half',
    //         'booking_slot'   => 'nullable',
    //         'from_time'      => 'nullable|date_format:H:i',
    //         'to_time'        => 'nullable|date_format:H:i|after:from_time',
    //     ]);
    //     Booking::create($request->all());

    //     return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    // }
    public function store(Request $request)
{
    $request->validate([
        'customer_name'  => 'required|string|max:255',
        'customer_email' => 'required|email',
        'booking_date'   => 'required|date',
        'booking_type'   => 'required|in:full_day,half_day,custom',
        'booking_slot'   => 'nullable|in:First Half,Second Half',
        'from_time'      => 'nullable|date_format:H:i',
        'to_time'        => 'nullable|date_format:H:i|after:from_time',
    ]);

    // Check for booking conflicts
    $date = $request->booking_date;
    $type = $request->booking_type;
    $slot = $request->booking_slot;
    $fromTime = $request->from_time;
    $toTime = $request->to_time;

    $existingBookings = Booking::where('booking_date', $date)->get();

    foreach ($existingBookings as $booking) {

        // Full Day conflicts with any booking
        if ($type === 'full_day' || $booking->booking_type === 'full_day') {
            return back()->withInput()->withErrors(['booking_date' => 'This day is already fully booked.']);
        }

        // Half Day conflicts
        if ($type === 'half_day') {
            if ($booking->booking_type === 'half_day' && $booking->booking_slot === $slot) {
                return back()->withInput()->withErrors(['booking_slot' => 'This slot is already booked.']);
            }
            if ($booking->booking_type === 'custom') {
                // Morning/Afternoon slot overlap
                $hourFrom = (int)explode(':', $fromTime)[0];
                $hourTo = (int)explode(':', $toTime)[0];
                $bookingFrom = (int)explode(':', $booking->from_time)[0];
                $bookingTo = (int)explode(':', $booking->to_time)[0];

                if ($slot === 'First Half' && $bookingFrom < 12) {
                    return back()->withInput()->withErrors(['booking_slot' => 'This slot overlaps with a custom booking.']);
                }
                if ($slot === 'Second Half' && $bookingFrom >= 12) {
                    return back()->withInput()->withErrors(['booking_slot' => 'This slot overlaps with a custom booking.']);
                }
            }
        }

        // Custom conflicts
        if ($type === 'custom') {
            $newFrom = strtotime($fromTime);
            $newTo = strtotime($toTime);
            $existingFrom = strtotime($booking->from_time);
            $existingTo = strtotime($booking->to_time);

            if ($booking->booking_type === 'full_day') {
                return back()->withInput()->withErrors(['from_time' => 'This day is already fully booked.']);
            }
            if ($booking->booking_type === 'half_day') {
                if ($booking->booking_slot === 'First Half' && $newTo <= strtotime('12:00')) {
                    return back()->withInput()->withErrors(['from_time' => 'Overlaps with first half booking.']);
                }
                if ($booking->booking_slot === 'Second Half' && $newFrom >= strtotime('12:00')) {
                    return back()->withInput()->withErrors(['from_time' => 'Overlaps with second half booking.']);
                }
            }
            if ($booking->booking_type === 'custom') {
                if ($newFrom < $existingTo && $newTo > $existingFrom) {
                    return back()->withInput()->withErrors(['from_time' => 'Time overlaps with another custom booking.']);
                }
            }
        }
    }

    Booking::create($request->all());

    // return redirect()->route('bookings.create')->with('success', 'Booking created successfully.');
    return back()->with('success', 'Booking created successfully.');
}


    /**
     * Display the specified booking.
     */
    public function show(Booking $booking)
    {
        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    /**
     * Update the specified booking in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'required|email',
            'booking_date'   => 'required|date',
            'booking_type'   => 'required|in:Full Day,Half Day,Custom',
            'booking_slot'   => 'nullable|in:First Half,Second Half',
            'from_time'      => 'nullable|date_format:H:i',
            'to_time'        => 'nullable|date_format:H:i|after:from_time',
        ]);

        $booking->update($request->all());

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified booking from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }

    public function checkExistingBookings(Request $request)
    {
        $date = $request->query('date');

        // Get all bookings for that date
        $bookings = Booking::where('booking_date', $date)->get();

        return response()->json($bookings);
    }
}