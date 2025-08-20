<?php

namespace App\Http\Requests;

use App\Models\Space;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->can('create-bookings');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'space_id' => [
                'required',
                'integer',
                'exists:spaces,id',
                function ($attribute, $value, $fail) {
                    $space = Space::find($value);
                    if (!$space || !$space->is_available) {
                        $fail('The selected space is not available for booking.');
                    }
                }
            ],
            'date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . now()->addMonths(6)->format('Y-m-d')
            ],
            'start_time' => [
                'required',
                'string',
                'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', // HH:MM format
                function ($attribute, $value, $fail) {
                    $time = Carbon::createFromFormat('H:i', $value);
                    if ($time->hour < 6 || $time->hour >= 23) {
                        $fail('Booking time must be between 6:00 AM and 11:00 PM.');
                    }
                }
            ],
            'duration' => [
                'required',
                'integer',
                'min:1',
                'max:12',
                function ($attribute, $value, $fail) {
                    if ($this->filled(['date', 'start_time'])) {
                        $startTime = Carbon::parse($this->date . ' ' . $this->start_time);
                        $duration = (int) $value; // Ensure duration is an integer
                        $endTime = $startTime->copy()->addHours($duration);

                        // Check if end time is within business hours
                        if ($endTime->hour > 23 || ($endTime->hour == 23 && $endTime->minute > 0)) {
                            $fail('Booking cannot extend beyond 11:00 PM.');
                        }
                    }
                }
            ],
            'notes' => [
                'nullable',
                'string',
                'max:500',
                'regex:/^[a-zA-Z0-9\s\-_.,()!?]+$/' // Allow safe characters only
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'space_id.exists' => 'The selected space does not exist.',
            'date.after_or_equal' => 'You cannot book spaces for past dates.',
            'date.before_or_equal' => 'You can only book up to 6 months in advance.',
            'start_time.regex' => 'Please provide a valid time in HH:MM format.',
            'duration.max' => 'Maximum booking duration is 12 hours.',
            'notes.regex' => 'Notes may only contain letters, numbers, spaces, and common punctuation.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->filled(['space_id', 'date', 'start_time', 'duration'])) {
                $space = Space::find($this->space_id);
                if ($space) {
                    $startTime = Carbon::parse($this->date . ' ' . $this->start_time);
                    $duration = (int) $this->duration; // Ensure duration is an integer
                    $endTime = $startTime->copy()->addHours($duration);

                    // Check if the space is available for this time period
                    if (!$space->isAvailableForPeriod($startTime, $endTime)) {
                        $validator->errors()->add('time', 'The selected time slot is not available.');
                    }
                }
            }
        });
    }
}
