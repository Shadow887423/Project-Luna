<?php

namespace Database\Seeders;

use App\Models\Confession;
use Illuminate\Database\Seeder;

class ConfessionSeeder extends Seeder
{
    /**
     * Idempotently ensure the default confession exists without modifying existing production records.
     */
    public function run(): void
    {
        if (Confession::query()->exists()) {
            return;
        }

        Confession::query()->create([
            'title' => Confession::DEFAULT_TITLE,
            'message' => Confession::DEFAULT_MESSAGE,
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
