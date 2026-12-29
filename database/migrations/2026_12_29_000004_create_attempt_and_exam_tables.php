<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
            $table->string('kind', 20)->default('official'); // official, retry, mastery, practice
            $table->string('status', 20)->default('in_progress'); // in_progress, submitted, graded, finalized
            $table->decimal('score', 6, 2)->nullable();
            $table->decimal('total_marks', 6, 2)->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('attempt_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('attempts')->cascadeOnDelete();
            $table->string('type', 20); // mcq, short, creative, writing
            $table->string('status', 20)->default('not_started'); // not_started, in_progress, submitted
            $table->timestamp('started_at')->nullable();
            $table->timestamp('deadline_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('attempts')->cascadeOnDelete();
            $table->foreignId('attempt_section_id')->constrained('attempt_sections')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('question_version_id')->constrained('question_versions')->cascadeOnDelete();
            $table->unsignedSmallInteger('order_no')->default(1);
        });

        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('attempts')->cascadeOnDelete();
            $table->foreignId('part_id')->constrained('parts')->cascadeOnDelete();
            $table->foreignId('question_version_id')->constrained('question_versions')->cascadeOnDelete();
            $table->longText('answer_text')->nullable();
            $table->foreignId('selected_option_id')->nullable()->constrained('mcq_options')->nullOnDelete();
            $table->string('status', 20)->default('draft'); // draft, submitted, queued, grading, graded, failed, appealed, finalized
            $table->decimal('score', 6, 2)->nullable();
            $table->boolean('is_official')->default(true);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['attempt_id', 'part_id']);
        });

        Schema::create('answer_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_id')->constrained('answers')->cascadeOnDelete();
            $table->string('disk', 30)->default('local');
            $table->string('path');
            $table->string('mime', 50);
            $table->unsignedInteger('size_bytes');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('creative_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('attempt_section_id')->constrained('attempt_sections')->cascadeOnDelete();
            $table->date('usage_date'); // Asia/Dhaka date
            $table->string('status', 20)->default('reserved'); // reserved, consumed, released
            $table->timestamps();
            $table->index(['user_id', 'usage_date']);
        });

        Schema::create('question_closures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->string('reason', 40)->default('user_viewed_model');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['user_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_closures');
        Schema::dropIfExists('creative_usage');
        Schema::dropIfExists('answer_images');
        Schema::dropIfExists('answers');
        Schema::dropIfExists('attempt_questions');
        Schema::dropIfExists('attempt_sections');
        Schema::dropIfExists('attempts');
    }
};
