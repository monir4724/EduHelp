<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_id')->unique()->constrained('answers')->cascadeOnDelete();
            $table->string('status', 20)->default('pending'); // pending, processing, done, failed
            $table->unsignedTinyInteger('attempts_count')->default(0);
            $table->timestamp('locked_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_id')->constrained('answers')->cascadeOnDelete();
            $table->string('grader_type', 20); // mcq, ai, teacher
            $table->foreignId('grader_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('score', 6, 2);
            $table->text('reason')->nullable();
            $table->json('raw_response')->nullable();
            $table->boolean('needs_review')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('criterion_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained('evaluations')->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
            $table->unsignedTinyInteger('score')->default(0);
            $table->text('evidence')->nullable();
            $table->text('missing')->nullable();
            $table->string('mistake_type', 40)->nullable();
        });

        Schema::create('appeals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_id')->unique()->constrained('answers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('status', 20)->default('appealed'); // appealed, accepted, rejected
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_reason')->nullable();
            $table->decimal('previous_score', 6, 2)->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('mistakes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('concept_id')->nullable()->constrained('concepts')->nullOnDelete();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
            $table->foreignId('question_id')->nullable()->constrained('questions')->nullOnDelete();
            $table->string('mistake_type', 40)->default('concept');
            $table->string('status', 20)->default('new'); // new, practicing, resolved, repeated
            $table->unsignedTinyInteger('pass_count')->default(0);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        Schema::create('study_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('chapter_id')->nullable()->constrained('chapters')->cascadeOnDelete();
            $table->string('title');
            $table->string('reason')->nullable();
            $table->boolean('is_done')->default(false);
            $table->unsignedSmallInteger('priority')->default(10);
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 40);
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('target_url')->nullable();
            $table->foreignId('chapter_id')->nullable()->constrained('chapters')->nullOnDelete();
            $table->foreignId('attempt_id')->nullable()->constrained('attempts')->nullOnDelete();
            $table->string('dedupe_key')->nullable()->unique();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name')->nullable();
            $table->string('action');
            $table->string('target_type', 50)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('study_plan_items');
        Schema::dropIfExists('mistakes');
        Schema::dropIfExists('appeals');
        Schema::dropIfExists('criterion_results');
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('grading_jobs');
    }
};
