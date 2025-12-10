<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class BookingService
{
    protected $slots;
    protected $maxPerSlot;

    public function __construct()
    {
        $this->slots = config('time_slots.slots', []);
        $this->maxPerSlot = (int) config('time_slots.max_bookings_per_slot_per_day', 2);
    }

    public function getAvailableTimeSlots(string $date): array
    {
        $d = Carbon::createFromFormat('Y-m-d', $date)->toDateString();

        $counts = Booking::select('time_slot', DB::raw('count(*) as cnt'))
            ->whereDate('date', $d)
            ->groupBy('time_slot')
            ->pluck('cnt', 'time_slot')
            ->toArray();

        $result = [];
        foreach ($this->slots as $slot) {
            $count = $counts[$slot] ?? 0;
            $remaining = max(0, $this->maxPerSlot - $count);
            $result[] = [
                'slot' => $slot,
                'available' => $remaining > 0,
                'remaining' => $remaining,
                'booked' => $count,
            ];
        }

        return $result;
    }

    public function createBooking(array $data): Booking
    {
        $date = $data['date'];
        $timeSlot = $data['time_slot'];

        return DB::transaction(function () use ($date, $timeSlot, $data) {
            $existingQuery = Booking::where('date', $date)
                ->where('time_slot', $timeSlot);

            $existing = $existingQuery->lockForUpdate()->get();
            $count = $existing->count();

            if ($count >= $this->maxPerSlot) {
                throw new Exception('Selected time slot is fully booked for this date.', 409);
            }

            $booking = Booking::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'message' => $data['message'] ?? null,
                'date' => $date,
                'time_slot' => $timeSlot,
            ]);

            return $booking;
        });
    }
}
