<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Club extends Model
{
    public const CATEGORIES = ['Olahraga', 'Seni', 'Keilmuan', 'Kerohanian', 'Sosial'];

    protected $fillable = ['name', 'slug', 'category', 'description', 'leader', 'contact', 'schedule', 'logo_url'];

    public function events(): HasMany
    {
        return $this->hasMany(ClubEvent::class);
    }

    // URL publik memakai slug, mis. /ukm/robotika
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
