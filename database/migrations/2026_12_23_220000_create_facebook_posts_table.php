<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facebook_posts', function (Blueprint $table) {
            $table->id();
            $table->text('post_url');
            $table->string('post_title', 255)->nullable();
            $table->string('post_category')->nullable();
            $table->timestampTz('post_date')->nullable();
            $table->timestamps();
            $table->unique(['post_url']);
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->foreignId('facebook_post_id')->nullable()->after('facebook_comment_id')->constrained('facebook_posts')->nullOnDelete();
        });

        $existingComments = DB::table('comments')
            ->whereNotNull('post_url')
            ->orderBy('id')
            ->get(['id', 'post_url', 'post_title', 'post_category', 'comment_date', 'created_at']);

        $postIds = [];

        foreach ($existingComments as $comment) {
            $key = hash('sha256', trim((string) $comment->post_url));

            if (! isset($postIds[$key])) {
                $postId = DB::table('facebook_posts')->insertGetId([
                    'post_url' => $comment->post_url,
                    'post_title' => $comment->post_title,
                    'post_category' => $comment->post_category,
                    'post_date' => $comment->comment_date ?: $comment->created_at,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $postIds[$key] = $postId;
            }

            DB::table('comments')
                ->where('id', $comment->id)
                ->update(['facebook_post_id' => $postIds[$key]]);
        }
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('facebook_post_id');
        });

        Schema::dropIfExists('facebook_posts');
    }
};
