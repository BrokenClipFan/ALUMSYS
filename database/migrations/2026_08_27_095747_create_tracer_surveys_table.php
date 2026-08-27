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
        Schema::create('tracer_surveys', function (Blueprint $table) {
            $table->id();

            // Employment Status & Survey
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('employment_status')->nullable(); // Fixed typo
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
        Schema::dropIfExists('tracer_surveys');
    }
};
