<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reported_user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('report_reason', [
                'spam','harassment','inappropriate_content','impersonation','other'
            ]);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('user_reports');
    }
};
