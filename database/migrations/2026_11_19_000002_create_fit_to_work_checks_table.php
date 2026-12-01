<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fit_to_work_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('check_date');
            $table->string('shift'); // Shift 1 (Siang), Shift 2 (Malam)
            $table->decimal('sleep_hours', 3, 1)->default(7.0);
            $table->time('wake_up_time')->default('05:00:00');
            $table->boolean('is_feeling_sick')->default(false);
            $table->text('sick_symptoms')->nullable();
            $table->boolean('is_taking_medication')->default(false);
            $table->string('medication_name')->nullable();
            $table->boolean('alcohol_consumed')->default(false);
            $table->boolean('has_family_problem')->default(false);
            $table->integer('blood_pressure_systolic')->default(120);
            $table->integer('blood_pressure_diastolic')->default(80);
            $table->integer('pulse_rate')->default(75);
            $table->decimal('temperature', 4, 1)->default(36.5);
            $table->boolean('fatigue_test_passed')->default(true);
            $table->enum('status', ['FIT', 'FIT_WITH_NOTE', 'UNFIT'])->default('FIT');
            $table->text('notes')->nullable();
            $table->text('action_taken')->nullable();
            $table->string('examiner_name')->default('Paramedic Site HSE');
            $table->timestamps();

            $table->index(['check_date', 'status']);
            $table->index(['employee_id', 'check_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fit_to_work_checks');
    }
};
