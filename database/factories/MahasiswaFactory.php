<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nim'           => $this->faker->unique()->numerify('20240#####'),
            'nama'          => $this->faker->name(),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'alamat'        => $this->faker->address(),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '2005-01-01'),
            'program_studi' => $this->faker->randomElement(['Teknik Informatika', 'Sistem Informasi', 'Teknik Elektro']),
            'angkatan'      => $this->faker->randomElement([2021, 2022, 2023, 2024]),
            'email'         => $this->faker->unique()->safeEmail(),
            'status'        => $this->faker->randomElement(['Aktif', 'Cuti', 'Lulus', 'Drop Out']),
            'agama'         => $this->faker->randomElement(['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']),
        ];
    }
}