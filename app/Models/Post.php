<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public const TYPES = ['berita', 'pengumuman'];

    protected $fillable = ['type', 'title', 'body', 'published_at'];

    protected $casts = ['published_at' => 'date'];
}
