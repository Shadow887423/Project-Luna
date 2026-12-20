<?php

namespace App\Console\Commands;

use App\Models\Confession;
use Illuminate\Console\Command;

class InitConfessionCommand extends Command
{
    protected $signature = 'luna:init-confession';

    protected $description = 'Safely initialize the canonical published confession only if none exists yet';

    public function handle(): int
    {
        if (Confession::query()->exists()) {
            $this->info('A confession record already exists. Leaving existing production data untouched.');

            return self::SUCCESS;
        }

        $confession = Confession::query()->create([
            'title' => Confession::DEFAULT_TITLE,
            'message' => Confession::DEFAULT_MESSAGE,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->info(sprintf('Published confession #%d initialized safely.', $confession->id));

        return self::SUCCESS;
    }
}
