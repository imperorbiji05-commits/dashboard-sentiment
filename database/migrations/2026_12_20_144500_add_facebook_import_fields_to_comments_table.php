<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            if (! Schema::hasColumn('comments', 'post_url')) {
                $table->text('post_url')->nullable()->after('facebook_comment_id');
            }

            if (! Schema::hasColumn('comments', 'post_title')) {
                $table->string('post_title', 255)->nullable()->after('post_url');
            }

            if (! Schema::hasColumn('comments', 'labelled_at')) {
                $table->timestampTz('labelled_at')->nullable()->after('sentiment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn(['post_url', 'post_title', 'labelled_at']);
        });
    }
};