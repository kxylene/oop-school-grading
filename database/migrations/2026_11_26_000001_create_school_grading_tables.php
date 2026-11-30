<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table): void { $table->id(); $table->string('student_number')->unique(); $table->string('first_name'); $table->string('last_name'); $table->string('email')->nullable(); $table->string('grade_level'); $table->string('status')->default('active'); $table->timestamps(); });
        Schema::create('subjects', function (Blueprint $table): void { $table->id(); $table->string('code')->unique(); $table->string('name'); $table->text('description')->nullable(); $table->boolean('is_active')->default(true); $table->timestamps(); });
        Schema::create('class_sections', function (Blueprint $table): void { $table->id(); $table->string('name'); $table->string('grade_level'); $table->string('school_year'); $table->foreignId('adviser_id')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps(); });
        Schema::create('enrollments', function (Blueprint $table): void { $table->id(); $table->foreignId('student_id')->constrained()->cascadeOnDelete(); $table->foreignId('class_section_id')->constrained()->cascadeOnDelete(); $table->string('school_year'); $table->timestamps(); $table->unique(['student_id', 'school_year']); });
        Schema::create('teaching_assignments', function (Blueprint $table): void { $table->id(); $table->foreignId('class_section_id')->constrained()->cascadeOnDelete(); $table->foreignId('subject_id')->constrained()->cascadeOnDelete(); $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete(); $table->timestamps(); $table->unique(['class_section_id', 'subject_id']); });
        Schema::create('assessments', function (Blueprint $table): void { $table->id(); $table->foreignId('teaching_assignment_id')->constrained()->cascadeOnDelete(); $table->string('title'); $table->string('type')->default('quiz'); $table->decimal('max_score', 7, 2); $table->decimal('weight', 5, 2)->default(100); $table->date('assessed_at'); $table->string('status')->default('draft'); $table->foreignId('created_by')->constrained('users')->cascadeOnDelete(); $table->timestamps(); });
        Schema::create('grades', function (Blueprint $table): void { $table->id(); $table->foreignId('assessment_id')->constrained()->cascadeOnDelete(); $table->foreignId('student_id')->constrained()->cascadeOnDelete(); $table->decimal('score', 7, 2); $table->text('remarks')->nullable(); $table->foreignId('entered_by')->constrained('users')->cascadeOnDelete(); $table->timestamps(); $table->unique(['assessment_id', 'student_id']); });
        Schema::create('audit_logs', function (Blueprint $table): void { $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('action'); $table->string('record_type'); $table->unsignedBigInteger('record_id')->nullable(); $table->json('details')->nullable(); $table->timestamps(); });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs'); Schema::dropIfExists('grades'); Schema::dropIfExists('assessments'); Schema::dropIfExists('teaching_assignments'); Schema::dropIfExists('enrollments'); Schema::dropIfExists('class_sections'); Schema::dropIfExists('subjects'); Schema::dropIfExists('students');
    }
};
