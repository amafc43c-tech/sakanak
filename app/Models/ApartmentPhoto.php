<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ApartmentPhoto extends Model
{
    protected $fillable = ['apartment_id', 'path', 'position'];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }

    public function url(): string
    {
        return Storage::disk('uploads')->url($this->path);
    }
}
