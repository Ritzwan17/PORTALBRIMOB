<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 10)->unique();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->tinyInteger('grade_level')->nullable(); // null = all levels
            $table->enum('type', ['normatif', 'adaptif', 'produktif', 'muatan_lokal'])->default('normatif');
            $table->integer('credit_hours')->default(2); // jam pelajaran per minggu
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subject_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['subject_id', 'user_id', 'classroom_id', 'academic_year_id'], 'subject_teacher_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_teachers');
        Schema::dropIfExists('subjects');
    }
};
