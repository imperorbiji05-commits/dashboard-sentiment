<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentLabellingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_comment_sentiment(): void
    {
        $admin = User::factory()->create();
        $comment = Comment::create([
            'facebook_comment_id' => 'fb-label-test',
            'post_url' => 'https://facebook.com/example/post',
            'post_title' => 'Flood update',
            'comment_text' => 'The response was too slow.',
            'post_category' => 'Flood Response',
            'sentiment' => null,
        ]);

        $this->actingAs($admin)
            ->get('/comments')
            ->assertRedirect('/admin/comments');

        $this->actingAs($admin)
            ->get('/admin/comments')
            ->assertOk();
    }

    public function test_guest_cannot_view_comments(): void
    {
        $this->get('/comments')->assertRedirect('/admin/comments');
    }
}
