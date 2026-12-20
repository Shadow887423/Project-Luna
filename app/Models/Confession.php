<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Confession extends Model
{
    use HasFactory;

    public const DEFAULT_TITLE = 'Under the Moonlight';

    public const DEFAULT_MESSAGE = <<<'TEXT'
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

    protected $table = 'confessions';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'message',
        'is_published',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * All responses submitted for this confession.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(ConfessionResponse::class, 'confession_id');
    }

    /**
     * The single voluntary response associated with this confession.
     */
    public function response(): HasOne
    {
        return $this->hasOne(ConfessionResponse::class, 'confession_id');
    }

    /**
     * Scope to confessions currently published and visible.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(function (Builder $subQuery): void {
                $subQuery
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Return paragraph lines split cleanly for gentle presentation.
     *
     * @return list<string>
     */
    public function getParagraphsAttribute(): array
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", $this->message);

        return array_values(array_filter(
            explode("\n\n", $normalized),
            static fn (string $paragraph): bool => trim($paragraph) !== ''
        ));
    }

    public function isCurrentlyPublished(): bool
    {
        if (! $this->is_published) {
            return false;
        }

        if ($this->published_at !== null && $this->published_at->isFuture()) {
            return false;
        }

        return true;
    }
}
