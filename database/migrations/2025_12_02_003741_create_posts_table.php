<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->string('image_url')->nullable();
            $table->boolean('is_banned')->default(false);
            $table->unsignedBigInteger('original_post_id')->nullable();
            $table->integer('repost_count')->default(0);
            $table->timestamps();

            $table->foreign('original_post_id')->references('id')->on('posts')->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::dropIfExists('posts');
    }
};
