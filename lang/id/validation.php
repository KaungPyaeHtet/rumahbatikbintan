<?php

return [
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi jika :other adalah :value.',
    'string' => ':attribute harus berupa teks.',
    'array' => ':attribute harus berupa daftar.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'regex' => 'Format :attribute tidak valid.',
    'in' => 'Pilihan :attribute tidak valid.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berupa file berjenis :values.',
    'date' => ':attribute harus berupa tanggal yang valid.',
    'after_or_equal' => ':attribute harus sama dengan atau setelah :date.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique' => ':attribute sudah digunakan.',
    'max' => ['string' => ':attribute maksimal :max karakter.', 'numeric' => ':attribute maksimal :max.', 'file' => ':attribute maksimal :max KB.', 'array' => ':attribute maksimal :max item.'],
    'min' => ['string' => ':attribute minimal :min karakter.', 'numeric' => ':attribute minimal :min.', 'file' => ':attribute minimal :min KB.', 'array' => ':attribute minimal :min item.'],
    'attributes' => ['name' => 'Nama', 'email' => 'Email', 'phone' => 'Nomor telepon', 'participants' => 'Jumlah peserta', 'package' => 'Paket workshop', 'date' => 'Tanggal', '_translation_locale' => 'Bahasa terjemahan', '_translation_group' => 'Bagian konten', 'translations' => 'Terjemahan'],
];
