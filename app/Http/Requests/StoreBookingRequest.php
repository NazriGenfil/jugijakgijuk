<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'coach_id' => ['required', 'integer'],
            'passengers' => ['required', 'array', 'list', 'min:1', 'max:'.config('booking.max_seats')],
            'passengers.*.seat_number' => ['required', 'string', 'distinct', 'max:10'],
            'passengers.*.passenger_name' => ['required', 'string', 'max:100'],
            'passengers.*.birth_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'passengers.*.gender' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
        ];
    }

    public function messages(): array
    {
        return [
            'passengers.max' => 'Maksimal :max kursi per transaksi.',
            'passengers.*.seat_number.distinct' => 'Nomor kursi tidak boleh sama.',
            'passengers.*.birth_date.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'passengers.*.*.required' => 'Lengkapi seluruh data penumpang.',
        ];
    }
}
