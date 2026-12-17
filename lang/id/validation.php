<?php

return [
    'required' => ':Attribute wajib diisi.',
    'accepted' => 'Setujui :attribute untuk melanjutkan.',
    'email' => 'Masukkan alamat email yang valid.',
    'unique' => ':Attribute sudah digunakan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'string' => ':Attribute harus berupa teks.',
    'date_format' => 'Format :attribute tidak valid.',
    'different' => ':Attribute dan :other harus berbeda.',
    'in' => 'Pilihan :attribute tidak valid.',
    'exists' => ':Attribute tidak ditemukan.',
    'distinct' => ':Attribute tidak boleh sama.',
    'min' => [
        'array' => 'Pilih minimal :min item.',
        'string' => 'Panjang :attribute minimal :min karakter.',
        'numeric' => ':Attribute minimal :min.',
    ],
    'max' => [
        'string' => 'Panjang :attribute maksimal :max karakter.',
        'numeric' => ':Attribute maksimal :max.',
    ],
    'between' => ['numeric' => ':Attribute harus antara :min sampai :max.'],
    'attributes' => [
        'name' => 'nama', 'identity_number' => 'nomor identitas', 'terms' => 'syarat dan ketentuan',
        'origin_station_id' => 'stasiun asal', 'destination_station_id' => 'stasiun tujuan',
        'stops.*' => 'stasiun pemberhentian', 'price' => 'harga', 'number' => 'nomor gerbong',
        'capacity' => 'kapasitas', 'class' => 'kelas', 'locomotive_id' => 'lokomotif',
        'departure' => 'waktu berangkat', 'arrival' => 'waktu tiba', 'method' => 'metode pembayaran',
    ],
];
