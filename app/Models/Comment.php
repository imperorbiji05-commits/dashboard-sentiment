<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = [
        'facebook_comment_id',
        'post_url',
        'post_title',
        'comment_text',
        'comment_date',
        'post_category',
        'sentiment',
        'labelled_at',
        'facebook_post_id',
    ];

    protected function casts(): array
    {
        return [
            'comment_date' => 'datetime',
            'labelled_at' => 'datetime',
        ];
    }

    public function facebookPost(): BelongsTo
    {
        return $this->belongsTo(FacebookPost::class, 'facebook_post_id');
    }
}
