<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demonstration data only. Every record is fictional and labelled "(Demo)".
        $this->call(DemoSeeder::class);
    }
}
