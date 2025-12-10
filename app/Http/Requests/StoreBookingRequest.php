<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        $slots = config('time_slots.slots', []);

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],

            'time_slot' => [
                'required',
                Rule::in($slots),

                Rule::unique('bookings')->where(fn ($q) =>
                $q->where('date', $this->input('date'))
                    ->where('email', $this->input('email'))
                    ->where('time_slot', $this->input('time_slot'))
                ),
            ],

            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }


    public function messages(): array
    {
        return [
            'time_slot.in' => 'The selected time slot is invalid.',
            'time_slot.unique' => 'You have already booked this time slot on this date.',
        ];
    }
}
