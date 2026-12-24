<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const COMMISSION_RATE = 0.5;

    protected $fillable = [
        'code',
        'apartment_id',
        'product',
        'student_name',
        'amount',
        'commission',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'commission' => 'decimal:2',
        ];
    }

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }

    public static function nextCode(): string
    {
        $last = static::query()->orderByDesc('id')->value('id') ?? 0;

        return 'BK-'.str_pad((string) ($last + 1), 2, '0', STR_PAD_LEFT);
    }
}
