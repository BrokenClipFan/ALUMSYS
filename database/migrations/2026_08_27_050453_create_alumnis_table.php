<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();

            // Foreign Key
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Personal Information
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('student_id')->unique();
            $table->string('course');
            $table->unsignedSmallInteger('graduation_year');
            $table->date('birthdate')->nullable();
            $table->string('gender')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('address')->nullable();
            
            // Bio & Skills
            $table->text('skills')->nullable();
            $table->text('biography')->nullable();

            // Employment Status & Survey
            $table->string('employment_status'); // Fixed typo
            $table->string('company_name')->nullable();
            $table->text('company_address')->nullable();
            $table->string('job_position')->nullable();
            $table->date('date_hired')->nullable();
            $table->string('salary_range')->nullable();
            $table->boolean('related_to_course')->nullable();

            // Employment Journey
            $table->string('waiting_time_before_first_job')->nullable();
            $table->string('first_job_source')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
