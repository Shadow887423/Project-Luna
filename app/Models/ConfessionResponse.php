<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfessionResponse extends Model
{
    use HasFactory;

    public const RESPONSE_YES = 'yes';
    public const RESPONSE_NO = 'no';
    public const RESPONSE_NEED_TIME = 'need_time';

    /**
     * Allowed response choices mapped to their exact respectful display wording.
     *
     * @var array<string, string>
     */
    public const OPTIONS = [
        self::RESPONSE_YES => "Yes, I'd love to.",
        self::RESPONSE_NO => 'No, but thank you for telling me.',
        self::RESPONSE_NEED_TIME => 'I need some time.',
    ];

    protected $table = 'confession_responses';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'confession_id',
        'response',
        'optional_message',
    ];

    /**
     * The confession this response belongs to.
     */
    public function confession(): BelongsTo
    {
        return $this->belongsTo(Confession::class, 'confession_id');
    }

    /**
     * Allowed canonical values for validation.
     *
     * @return list<string>
     */
    public static function allowedValues(): array
    {
        return array_keys(self::OPTIONS);
    }

    public function getResponseLabelAttribute(): string
    {
        return self::OPTIONS[$this->response] ?? $this->response;
    }
}
