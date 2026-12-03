<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date('date') ?? now();

        $bookings = Booking::with('service')
            ->onDate($date->toDateString())
            ->get();

        $services = Service::orderBy('name')->get();

        return view('admin.dashboard', compact('date', 'bookings', 'services'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled',
        ]);

        try {
            $booking->update($data);
        } catch (QueryException $e) {
            // يحدث عند محاولة إعادة تأكيد موعد أصبح محجوزاً من زبون آخر
            return back()->with('error', 'This slot is already booked by another client.');
        }

        return back()->with('success', 'Booking status updated.');
    }
}