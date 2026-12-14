<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\School;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Rīgas 1. vidusskola', 'Valmieras tehnikums'] as $name) {
            $school = School::firstOrCreate(['name' => $name]);

            // A student must pick a group when registering, so a few groups need to exist.
            foreach (['10.a', '10.b', '11.a'] as $group) {
                Group::firstOrCreate(['name' => $group, 'school_id' => $school->id]);
            }
        }

        foreach (['Matemātika', 'Latviešu valoda', 'Angļu valoda', 'Fizika', 'Informātika', 'Vēsture'] as $name) {
            Subject::firstOrCreate(['name' => $name]);
        }
    }
}
