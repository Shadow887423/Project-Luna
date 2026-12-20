<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PREVIOUS_MESSAGE = <<<'TEXT'
I think you already know who this is, and I just want you to know that I've fallen for you.

I don't know exactly when it happened, but somewhere along the way, the little conversations, your smile, and the moments we shared became something I genuinely looked forward to. Even the smallest things about you somehow manage to make my day better.

I love how you can make an ordinary day feel a little more special just by being there. I find myself remembering little things about you, hoping you're doing well, and wishing I could see you smile more often.

I'm not telling you this because I expect you to feel the same way. I just wanted to be honest about what I've been feeling.

Whatever your feelings may be, I hope we can still be comfortable around each other. I don't want you to feel pressured or obligated to give me an answer.

I'm just glad I got to know you. Merry Christmas. ❤️
TEXT;

    private const UPDATED_MESSAGE = <<<'TEXT'
Hi Mon,

I guess you weren't expecting something like this, but yeah... I think you might have already suspected something based on my actions, and well, your suspicions were right. I've fallen for you.

And yes, I call you Luna because it reminds me of "Mon." It's a little nickname I came up with for you, and somehow, it just felt right.

Going back to the confession, I don't know exactly when it happened, but somewhere along the way, the little conversations, your smile, and the moments we shared became something I genuinely looked forward to. Even the smallest things about you somehow manage to make my day better.

I love how you can make an ordinary day feel a little more special just by being there. I find myself remembering little things about you, hoping you're doing well, and wishing I could see you smile more often.

I'm not telling you this because I expect you to feel the same way. I just wanted to be honest about what I've been feeling.

Whatever your feelings may be, I hope we can still be comfortable around each other. I don't want you to feel pressured or obligated to give me an answer. Take all the time you need, and please know that I'll respect whatever you feel.

I'm just glad I got to know you, Mon. Thank you for being someone who made ordinary moments feel a little less ordinary.

Merry Christmas. ❤️
TEXT;

    /**
     * Safely update existing confession records that still hold the previous default wording.
     */
    public function up(): void
    {
        DB::table('confessions')
            ->where('message', self::PREVIOUS_MESSAGE)
            ->update([
                'message' => self::UPDATED_MESSAGE,
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the wording change only for rows still matching the updated default message.
     */
    public function down(): void
    {
        DB::table('confessions')
            ->where('message', self::UPDATED_MESSAGE)
            ->update([
                'message' => self::PREVIOUS_MESSAGE,
                'updated_at' => now(),
            ]);
    }
};
