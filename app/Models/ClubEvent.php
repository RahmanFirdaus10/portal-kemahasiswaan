<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClubEvent extends Model
{
    protected $fillable = ['club_id', 'title', 'description', 'location', 'starts_at', 'ends_at'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    // Agenda yang belum selesai (hari ini ke depan), urut dari yang terdekat
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('starts_at', '>=', now()->startOfDay())
                ->orWhere('ends_at', '>=', now());
        })->orderBy('starts_at');
    }
}
