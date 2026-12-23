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
            ->assertOk()
            ->assertSee('Imported Facebook Comments')
            ->assertSee('Unlabelled');

        $this->actingAs($admin)
            ->post("/comments/{$comment->id}/sentiment", [
                'sentiment' => 'negative',
            ])
            ->assertRedirect();

        $comment->refresh();

        $this->assertSame('negative', $comment->sentiment);
        $this->assertNotNull($comment->labelled_at);
    }

    public function test_guest_cannot_view_comments(): void
    {
        $this->get('/comments')->assertRedirect('/login');
    }

    public function test_admin_can_delete_one_comment(): void
    {
        $admin = User::factory()->create();
        $comment = Comment::create([
            'facebook_comment_id' => 'fb-delete-one',
            'post_url' => 'https://facebook.com/example/post',
            'comment_text' => 'Delete this comment.',
            'post_category' => 'Flood Response',
        ]);

        $this->actingAs($admin)
            ->delete("/comments/{$comment->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_admin_can_delete_all_comments(): void
    {
        $admin = User::factory()->create();

        Comment::create([
            'facebook_comment_id' => 'fb-delete-all-1',
            'post_url' => 'https://facebook.com/example/post',
            'comment_text' => 'First comment.',
            'post_category' => 'Flood Response',
        ]);
        Comment::create([
            'facebook_comment_id' => 'fb-delete-all-2',
            'post_url' => 'https://facebook.com/example/post',
            'comment_text' => 'Second comment.',
            'post_category' => 'Water Supply',
        ]);

        $this->actingAs($admin)
            ->delete('/comments')
            ->assertRedirect('/comments');

        $this->assertDatabaseCount('comments', 0);
    }
}
