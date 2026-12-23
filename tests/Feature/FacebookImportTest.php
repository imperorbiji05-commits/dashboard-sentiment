<?php

namespace Tests\Feature;

use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FacebookImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(\App\Models\User::factory()->create());
    }

    public function test_import_page_is_accessible(): void
    {
        $this->get('/import/facebook')
            ->assertRedirect('/admin/facebook-import');

        $this->get('/admin/facebook-import')
            ->assertOk()
            ->assertSee('Upload Facebook comments CSV')
            ->assertSee('Facebook comments CSV');
    }

    public function test_csv_preview_accepts_the_required_fields(): void
    {
        $csv = implode("\n", [
            'facebook_comment_id,post_url,postTitle,comment_text,comment_date,post_category,sentiment',
            'fb-1,https://facebook.com/post,Example post,Good service,2026-12-20 08:30:00,Flood Response,positive',
        ]);

        $file = UploadedFile::fake()->createWithContent('comments.csv', $csv);

        $this->post('/import/facebook/preview', [
            'csv_file' => $file,
            'post_category' => 'Flood Response',
        ])
            ->assertRedirect('/admin/facebook-import');
    }

    public function test_save_creates_labelled_records_and_utc_timestamp(): void
    {
        $this->post('/import/facebook/save', [
            'rows' => [
                [
                    'facebook_comment_id' => 'fb-labelled',
                    'post_url' => 'https://facebook.com/post',
                    'post_title' => 'Example post',
                    'comment_text' => 'Good service',
                    'comment_date' => '2026-12-20T08:30:00+08:00',
                    'post_category' => 'Flood Response',
                    'sentiment' => 'positive',
                ],
                [
                    'facebook_comment_id' => 'fb-unlabelled',
                    'post_url' => 'https://facebook.com/post',
                    'post_title' => 'Example post',
                    'comment_text' => 'The repair is slow and terrible',
                    'comment_date' => null,
                    'post_category' => 'Water Supply',
                    'sentiment' => 'positive',
                ],
            ],
        ])->assertRedirect('/admin/facebook-import');

        $labelled = Comment::where('facebook_comment_id', 'fb-labelled')->firstOrFail();
        $unlabelled = Comment::where('facebook_comment_id', 'fb-unlabelled')->firstOrFail();

        $this->assertSame('positive', $labelled->sentiment);
        $this->assertNotNull($labelled->labelled_at);
        $this->assertNotNull($unlabelled->labelled_at);
        $this->assertSame('negative', $unlabelled->sentiment);
        $this->assertSame('Flood Response', $labelled->post_category);
    }

    public function test_preview_generates_sentiment_and_ignores_csv_sentiment_column(): void
    {
        $csv = implode("\n", [
            'facebook_comment_id,post_url,postTitle,comment_text,comment_date,sentiment',
            'fb-auto,https://facebook.com/post,Example post,The website is slow and the response time is terrible,2026-12-20 08:30:00,positive',
        ]);

        $file = UploadedFile::fake()->createWithContent('comments.csv', $csv);

        $this->post('/import/facebook/preview', [
            'csv_file' => $file,
        ])
            ->assertRedirect('/admin/facebook-import')
            ->assertSessionHas('facebook_preview_rows', function (array $rows) {
                return $rows[0]['sentiment'] === 'negative'
                    && $rows[0]['post_category'] === 'Digital Availability & Response Time';
            });

        $this->get('/import/facebook')
            ->assertRedirect('/admin/facebook-import');
    }
}
