<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('facebook_comment_id')->nullable()->unique();
            $table->text('comment_text');
            $table->string('post_category')->nullable();
            $table->enum('sentiment', ['positive', 'neutral', 'negative'])
              ->nullable();
            $table->timestamp('comment_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
