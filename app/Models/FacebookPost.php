<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FacebookPost extends Model
{
    protected $table = 'facebook_posts';

    protected $fillable = [
        'post_url',
        'post_title',
        'post_category',
        'post_date',
    ];

    protected function casts(): array
    {
        return [
            'post_date' => 'datetime',
        ];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'facebook_post_id');
    }

    protected static function booted(): void
    {
        static::deleting(function (FacebookPost $post) {
            $post->comments()->delete();
        });
    }
}
