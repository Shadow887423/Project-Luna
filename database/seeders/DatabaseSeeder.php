<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed non-destructive initial confession content for local setup.
     */
    public function run(): void
    {
        $this->call([
            ConfessionSeeder::class,
        ]);
    }
}
