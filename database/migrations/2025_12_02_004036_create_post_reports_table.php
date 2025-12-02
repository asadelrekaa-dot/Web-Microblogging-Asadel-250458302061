<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('post_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reported_post_id')->constrained('posts')->cascadeOnDelete();
            $table->enum('report_reason', [
                'spam','harassment','hate_speech','explicit_content','copyright_infringement','other'
            ]);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('post_reports');
    }
};
