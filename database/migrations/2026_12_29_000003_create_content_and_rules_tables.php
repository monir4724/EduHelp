<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
            $table->string('type', 20); // mcq, short, creative, writing
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('question_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->unsignedInteger('version_number')->default(1);
            $table->string('status', 20)->default('draft'); // draft, published
            $table->text('stimulus')->nullable();
            $table->text('stem')->nullable();
            $table->string('textbook_ref')->nullable();
            $table->unsignedSmallInteger('marks')->default(1);
            $table->text('model_answer')->nullable();
            $table->foreignId('concept_id')->nullable()->constrained('concepts')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_version_id')->constrained('question_versions')->cascadeOnDelete();
            $table->string('label', 10)->nullable(); // ক, খ, গ, ঘ
            $table->text('prompt')->nullable();
            $table->unsignedSmallInteger('marks')->default(1);
            $table->unsignedSmallInteger('order_no')->default(1);
            $table->text('key_points')->nullable();
        });

        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained('parts')->cascadeOnDelete();
            $table->text('description');
            $table->unsignedTinyInteger('max_score')->default(1);
            $table->foreignId('concept_id')->nullable()->constrained('concepts')->nullOnDelete();
            $table->unsignedSmallInteger('order_no')->default(1);
        });

        Schema::create('mcq_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained('parts')->cascadeOnDelete();
            $table->text('text');
            $table->boolean('is_correct')->default(false);
            $table->unsignedSmallInteger('order_no')->default(1);
        });

        Schema::create('test_blueprints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->unique()->constrained('subjects')->cascadeOnDelete();
            $table->unsignedSmallInteger('mcq_count')->default(10);
            $table->unsignedSmallInteger('short_count')->default(3);
            $table->unsignedSmallInteger('creative_count')->default(1);
            $table->unsignedSmallInteger('mcq_minutes')->default(10);
            $table->unsignedSmallInteger('short_minutes')->default(9);
            $table->unsignedSmallInteger('creative_minutes_per_q')->default(20);
            $table->timestamps();
        });

        Schema::create('mark_schemes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->unique()->constrained('subjects')->cascadeOnDelete();
            $table->unsignedSmallInteger('creative')->default(50);
            $table->unsignedSmallInteger('short')->default(20);
            $table->unsignedSmallInteger('mcq')->default(30);
            $table->unsignedSmallInteger('practical')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 64)->primary();
            $table->string('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('mark_schemes');
        Schema::dropIfExists('test_blueprints');
        Schema::dropIfExists('mcq_options');
        Schema::dropIfExists('criteria');
        Schema::dropIfExists('parts');
        Schema::dropIfExists('question_versions');
        Schema::dropIfExists('questions');
    }
};
