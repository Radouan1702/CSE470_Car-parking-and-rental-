<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'parking_id' => ['required', 'exists:parking_listings,id'],
            'car_type' => ['required', Rule::in(['small', 'medium', 'large'])],
            'start_datetime' => [
                'required', 
                'date', 
                'after:now',
            ],
            'end_datetime' => [
                'required', 
                'date', 
                'after:start_datetime',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parking_id.required' => 'Please select a parking space.',
            'parking_id.exists' => 'The selected parking space does not exist.',
            'car_type.required' => 'Please select your car type.',
            'car_type.in' => 'Please select a valid car type (small, medium, or large).',
            'start_datetime.required' => 'Please select a start date and time.',
            'start_datetime.after' => 'Start date must be in the future.',
            'end_datetime.required' => 'Please select an end date and time.',
            'end_datetime.after' => 'End date must be after the start date.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if parking has pricing for selected car type
            if ($this->parking_id && $this->car_type) {
                $parking = \App\Models\ParkingListing::find($this->parking_id);
                if ($parking) {
                    $hasPricing = $parking->pricing()
                        ->where('car_type', $this->car_type)
                        ->exists();
                    
                    if (!$hasPricing) {
                        $validator->errors()->add(
                            'car_type', 
                            'This parking does not accept ' . $this->car_type . ' cars.'
                        );
                    }
                }
            }

            // Check minimum booking duration (at least 1 hour)
            if ($this->start_datetime && $this->end_datetime) {
                $start = \Carbon\Carbon::parse($this->start_datetime);
                $end = \Carbon\Carbon::parse($this->end_datetime);
                $hours = $start->diffInHours($end);
                
                if ($hours < 1) {
                    $validator->errors()->add(
                        'end_datetime', 
                        'Minimum booking duration is 1 hour.'
                    );
                }

                // Keep bookings within a single day to match provider availability slots (date + start/end time).
                if ($start->toDateString() !== $end->toDateString()) {
                    $validator->errors()->add(
                        'end_datetime',
                        'Bookings must start and end on the same date.'
                    );
                    return;
                }

                // Validate provider availability for the requested time window (Feature #4 + #6).
                if ($this->parking_id) {
                    $parking = \App\Models\ParkingListing::find($this->parking_id);
                    if ($parking) {
                        // If provider hasn't configured any availability at all, give a clear message.
                        if (!$parking->availability()->exists()) {
                            $validator->errors()->add(
                                'start_datetime',
                                'This parking spot is not bookable yet because the provider has not set availability.'
                            );
                            return;
                        }

                        $date = $start->toDateString();
                        $startTime = $start->format('H:i');
                        $endTime = $end->format('H:i');

                        $hasAvailability = $parking->availability()
                            ->where('date', $date)
                            ->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime)
                            ->where('is_available', true)
                            ->exists();

                        if (!$hasAvailability) {
                            $validator->errors()->add(
                                'start_datetime',
                                'This parking spot is not available for the selected date/time.'
                            );
                        }

                        // Prevent double-booking on confirmed bookings
                        $overlap = \App\Models\Booking::where('parking_id', $parking->id)
                            ->where(function ($q) use ($start, $end) {
                                $q->where('check_in_date', '<', $end)
                                  ->where('check_out_date', '>', $start);
                            })
                            ->where(function ($q) {
                                $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                            })
                            ->exists();

                        if ($overlap) {
                            $validator->errors()->add(
                                'start_datetime',
                                'This time slot is already booked.'
                            );
                        }
                    }
                }
            }
        });
    }
}
