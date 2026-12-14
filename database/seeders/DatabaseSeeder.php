<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reģistrācijas formā skolām jau jābūt datubāzē.
        foreach (['Rīgas 1. vidusskola', 'Valmieras tehnikums'] as $name) {
            School::firstOrCreate(['name' => $name]);
        }

        foreach (['Matemātika', 'Latviešu valoda', 'Angļu valoda', 'Fizika', 'Informātika', 'Vēsture'] as $name) {
            Subject::firstOrCreate(['name' => $name]);
        }
    }
}
