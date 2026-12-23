<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];

    protected function casts(): array
    {
        return [
            'comment_date' => 'datetime',
            'labelled_at' => 'datetime',
        ];
    }
}
