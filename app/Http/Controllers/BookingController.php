<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private const STEP = 30; // minutes between slots

    public function index()
    {
        $services = Service::active()->orderBy('name')->get();

        return view('booking.index', compact('services'));
    }

    public function slots(Request $request): JsonResponse
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date_format:Y-m-d',
        ]);

        return response()->json($this->availableSlots((int) $data['service_id'], $data['date']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date_format:Y-m-d',
            'time' => 'required|date_format:H:i',
            'customer_name' => 'required|string|min:2|max:80',
            'customer_phone' => ['required', 'regex:/^\+?[0-9 ]{8,20}$/'],
            'customer_email' => 'nullable|email|max:120',
            'notes' => 'nullable|string|max:300',
        ]);

        $service = Service::active()->findOrFail($data['service_id']);

        // Never trust the browser: re-check availability on the server.
        $available = $this->availableSlots($service->id, $data['date'])['slots'];
        if (!in_array($data['time'], $available, true)) {
            return back()->withInput()->withErrors([
                'time' => 'Sorry, this time is no longer available. Please choose another one.',
            ]);
        }

        $start = Carbon::createFromFormat('Y-m-d H:i', $data['date'] . ' ' . $data['time']);

        try {
            $booking = Booking::create([
                'service_id' => $service->id,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'notes' => $data['notes'] ?? null,
                'booking_date' => $data['date'],
                'start_time' => $start->format('H:i:s'),
                'end_time' => $start->copy()->addMinutes($service->duration_minutes)->format('H:i:s'),
                'status' => 'confirmed',
            ]);
        } catch (QueryException $e) {
            // The unique slot_key index caught a simultaneous booking.
            return back()->withInput()->withErrors([
                'time' => 'This slot was just booked by someone else. Please choose another one.',
            ]);
        }

        return redirect()->route('booking.index')->with('booked', [
            'name' => $booking->customer_name,
            'service' => $service->name,
            'date' => $booking->booking_date->format('D, M j, Y'),
            'time' => substr($booking->start_time, 0, 5),
        ]);
    }

    private function availableSlots(int $serviceId, string $date): array
    {
        $service = Service::findOrFail($serviceId);
        $day = Carbon::createFromFormat('Y-m-d', $date)->startOfDay();

        if ($day->lt(now()->startOfDay())) {
            return ['closed' => true, 'reason' => 'past', 'slots' => []];
        }

        $hours = Availability::where('weekday', $day->dayOfWeek)->first();

        if (!$hours || !$hours->is_open || !$hours->opens_at || !$hours->closes_at) {
            return ['closed' => true, 'reason' => 'closed', 'slots' => []];
        }

        $open = $this->toMinutes($hours->opens_at);
        $close = $this->toMinutes($hours->closes_at);
        $duration = $service->duration_minutes;

        // Existing bookings for that day, as [start, end] in minutes.
        $booked = Booking::whereDate('booking_date', $date)
            ->notCancelled()
            ->get(['start_time', 'end_time'])
            ->map(fn($b) => [$this->toMinutes($b->start_time), $this->toMinutes($b->end_time)]);

        $slots = [];

        for ($t = $open; $t + $duration <= $close; $t += self::STEP) {
            $end = $t + $duration;

            // Overlap check: the slot is blocked if any booking intersects it.
            $overlaps = $booked->contains(fn($range) => $t < $range[1] && $end > $range[0]);

            if (!$overlaps) {
                $slots[] = sprintf('%02d:%02d', intdiv($t, 60), $t % 60);
            }
        }

        return ['closed' => false, 'reason' => null, 'slots' => $slots];
    }

    private function toMinutes(string $time): int
    {
        [$h, $m] = array_map('intval', explode(':', substr($time, 0, 5)));

        return $h * 60 + $m;
    }
}