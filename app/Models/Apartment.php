<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Apartment extends Model
{
    public const STATUSES = [
        'Available (2 beds)',
        'Available (3 beds)',
        'Pending Approval',
        'Fully Booked',
    ];

    public const CATEGORIES = ['Youth', 'Girls'];

    public const REVIEW_PUBLISHED = 'published';
    public const REVIEW_PENDING = 'pending';
    public const REVIEW_REJECTED = 'rejected';

    protected $fillable = [
        'owner_id',
        'title',
        'location',
        'details',
        'rooms',
        'category',
        'university',
        'beds_label',
        'price_per_bed',
        'triple_price',
        'double_price',
        'inspection_date',
        'status',
        'review_status',
        'paused',
        'video_path',
        'video_original_name',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
            'paused' => 'boolean',
            'price_per_bed' => 'decimal:2',
            'triple_price' => 'decimal:2',
            'double_price' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ApartmentPhoto::class)->orderBy('position');
    }

    public function visitRequests(): HasMany
    {
        return $this->hasMany(VisitRequest::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class)->latestOfMany();
    }

    public function coverPhoto(): ?ApartmentPhoto
    {
        return $this->photos->first();
    }

    public function nextStatus(): string
    {
        $index = array_search($this->status, self::STATUSES, true);

        if ($index === false) {
            return self::STATUSES[0];
        }

        return self::STATUSES[($index + 1) % count(self::STATUSES)];
    }

    public function isAvailable(): bool
    {
        return ! $this->paused && str_contains($this->status, 'Available');
    }

    public function isBooked(): bool
    {
        return ! $this->paused && str_contains($this->status, 'Booked');
    }
}
