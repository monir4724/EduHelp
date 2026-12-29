<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('class_level');
            $table->string('medium', 20)->default('bangla');
            $table->string('stream', 30)->nullable();
            $table->foreignId('fourth_subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->foreignId('school_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->unsignedSmallInteger('academic_year')->default(2026);
            $table->boolean('email_reminders')->default(true);
            $table->timestamps();
        });

        Schema::create('student_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exam_system_id')->nullable()->constrained('exam_systems')->nullOnDelete();
            $table->string('name');
            $table->date('exam_date')->nullable();
            $table->unsignedTinyInteger('order_no')->default(1);
            $table->timestamps();
        });

        Schema::create('exam_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_exam_id')->constrained('student_exams')->cascadeOnDelete();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
            $table->unique(['student_exam_id', 'chapter_id']);
        });

        Schema::create('chapter_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
            $table->string('status', 20)->default('not_started'); // not_started, in_progress, completed
            $table->timestamp('status_since')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->boolean('is_mastered')->default(false);
            $table->timestamp('mastered_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'chapter_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapter_progress');
        Schema::dropIfExists('exam_chapters');
        Schema::dropIfExists('student_exams');
        Schema::dropIfExists('student_profiles');
    }
};
