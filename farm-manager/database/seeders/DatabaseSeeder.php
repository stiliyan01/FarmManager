<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        activity()->disableLogging();

        $this->call([
            RegionSeeder::class,
            SpeciesSeeder::class,
            MedicationSeeder::class,
            VaccinationSchemeSeeder::class,

            UserSeeder::class,
            FarmSeeder::class,
            AnimalSeeder::class,
            VetEventSeeder::class,
            InspectionSeeder::class,
        ]);

        activity()->enableLogging();

        $this->call(ActivityLogSeeder::class);
    }
}
