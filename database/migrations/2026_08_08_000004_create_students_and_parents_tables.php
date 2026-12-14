<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('relationship')->default('Parent');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('occupation')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('student_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Full Fee, Half Fee, Scholarship, Custom Discount
            $table->decimal('discount_percentage', 5, 2)->default(0.00); // e.g. 50.00 for 50%
            $table->decimal('fixed_discount_amount', 15, 2)->default(0.00);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id_number')->unique(); // e.g. STU-2026-0001
            $table->string('admission_number')->unique();  // e.g. ADM-2026-0001
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('dob');
            $table->string('photo_path')->nullable();
            
            $table->foreignId('guardian_id')->nullable()->constrained('guardians')->nullOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('student_category_id')->nullable()->constrained('student_categories')->nullOnDelete();

            $table->date('admission_date');
            $table->enum('status', ['active', 'inactive', 'graduated', 'transferred', 'withdrawn'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('student_categories');
        Schema::dropIfExists('guardians');
    }
};
