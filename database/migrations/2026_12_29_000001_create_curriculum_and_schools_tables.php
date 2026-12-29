<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('merged_into_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('exam_systems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->string('system_type', 30)->default('three_exam'); // two_exam, three_exam
            $table->string('name')->nullable();
            $table->unsignedSmallInteger('academic_year')->default(2026);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        Schema::create('curriculum_versions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('version_id')->constrained('curriculum_versions')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('class_level')->default(9);
            $table->string('medium', 20)->default('bangla');
            $table->string('stream', 30)->nullable(); // science, humanities, business
            $table->boolean('is_fourth_subject')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('papers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('paper_id')->nullable()->constrained('papers')->nullOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('order_no')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('concepts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concepts');
        Schema::dropIfExists('chapters');
        Schema::dropIfExists('papers');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('curriculum_versions');
        Schema::dropIfExists('exam_systems');
        Schema::dropIfExists('schools');
    }
};
