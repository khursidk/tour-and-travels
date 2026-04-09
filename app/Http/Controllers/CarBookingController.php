<?php

namespace App\Http\Controllers;

use App\Models\CarBooking;
use Illuminate\Http\Request;

class CarBookingController extends Controller
{
    public function index()
    {
        $bookings = CarBooking::with('car')->latest()->get();
        return view('admin.car-bookings.index', compact('bookings'));
    }

    public function show(CarBooking $car_booking)
    {
        // Use local variable $booking to keep compatibility with show.blade.php
        $booking = $car_booking;
        $booking->load('car');
        return view('admin.car-bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, CarBooking $car_booking)
    {
        $request->validate([
            'booking_status' => 'required|string|in:Pending,Confirmed,Cancelled,Completed',
            'payment_status' => 'required|string|in:Pending,Paid',
        ]);

        $car_booking->booking_status = $request->booking_status;
        $car_booking->payment_status = $request->payment_status;
        $car_booking->save();

        return redirect()->back()->with('success', 'Booking status updated successfully.');
    }

    public function destroy(CarBooking $car_booking)
    {
        $car_booking->delete();

        return redirect()->route('admin.car-bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
