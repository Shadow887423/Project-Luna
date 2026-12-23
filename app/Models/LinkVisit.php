<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LinkVisit extends Model
{
    public const PAGE_LANDING = 'landing';
    public const PAGE_CONFESSION = 'confession';

    public const PAGE_LABELS = [
        self::PAGE_LANDING => 'Landing Page',
        self::PAGE_CONFESSION => 'Confession Letter',
    ];

    public $timestamps = false;

    protected $table = 'link_visits';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'page',
        'confession_id',
        'visitor_token',
        'device_type',
        'browser',
        'referrer_host',
        'opened_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
        ];
    }

    public function confession(): BelongsTo
    {
        return $this->belongsTo(Confession::class, 'confession_id');
    }

    public function getPageLabelAttribute(): string
    {
        return self::PAGE_LABELS[$this->page] ?? ucfirst($this->page);
    }
}
