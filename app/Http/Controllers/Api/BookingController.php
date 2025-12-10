<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Services\BookingService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class BookingController extends Controller
{
    use ApiResponse;

    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function timeSlots(Request $request): JsonResponse
    {
        $request->validate([
            'date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $date = $request->query('date');

        $slots = $this->bookingService->getAvailableTimeSlots($date);

        return $this->success($slots, 'Time slots for ' . $date);
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        $payload = $request->only(['name', 'email', 'message', 'date', 'time_slot']);

        try {
            $booking = $this->bookingService->createBooking($payload);
            return $this->success(new BookingResource($booking), 'Booking created successfully', 201);
        } catch (Exception $ex) {
            if ($ex->getCode() === 409) {
                return $this->error($ex->getMessage(), 409);
            }
            return $this->error($ex->getMessage() ?: 'Failed to create booking', 500);
        }
    }
}
