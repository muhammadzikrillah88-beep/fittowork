<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Pertanyaan Fit to Work
        Schema::create('fit_to_work_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question_code', 50)->unique();
            $table->text('question_indonesian');
            $table->text('question_english')->nullable();
            $table->string('question_type', 50)->default('text'); // sleep, text, boolean, select
            $table->json('options')->nullable(); // e.g. ["1 jam", "2 jam", "3 jam", "4 jam", "5 jam", "Tidak tidur"]
            $table->string('placeholder', 255)->nullable();
            $table->string('category', 100)->default('GENERAL');
            $table->boolean('is_mandatory_when_yes')->default(true);
            $table->string('risk_level', 50)->default('FIT_WITH_NOTE'); // FIT_WITH_NOTE, UNFIT
            $table->integer('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Master Tindak Lanjut / Next Action Fit to Work
        Schema::create('fit_to_work_next_actions', function (Blueprint $table) {
            $table->id();
            $table->string('action_code', 50)->unique();
            $table->string('action_name', 255);
            $table->string('action_type', 50)->default('REST'); // REST, MEDICAL_CHECK, REFERRAL, REASSIGNMENT, COUNSELING, MONITORING
            $table->string('severity_trigger', 50)->default('ALL'); // UNFIT, FIT_WITH_NOTE, ALL
            $table->string('target_role', 255)->default('Paramedic Site');
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->nullable(); // e.g. 30 minutes rest
            $table->integer('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Master Supervisor / Pengawas Lapangan & Tenaga Medis
        Schema::create('fit_to_work_supervisors', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 50)->nullable();
            $table->string('name', 255);
            $table->string('position', 255);
            $table->string('department', 255);
            $table->string('phone', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('site_code', 50)->default('STC');
            $table->string('company_code', 50)->default('TIM');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Master Kriteria & Parameter Kebugaran Kerja
        Schema::create('fit_to_work_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('criteria_code', 50)->unique();
            $table->string('name', 255);
            $table->string('category', 100); // Tekanan Darah, Durasi Tidur, Suhu Tubuh, Denyut Nadi, Alkohol
            $table->decimal('normal_min', 8, 2)->nullable();
            $table->decimal('normal_max', 8, 2)->nullable();
            $table->decimal('warning_min', 8, 2)->nullable();
            $table->decimal('warning_max', 8, 2)->nullable();
            $table->string('unfit_threshold', 255)->nullable();
            $table->string('unit', 50)->nullable(); // mmHg, Jam, °C, bpm
            $table->text('action_guideline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fit_to_work_criteria');
        Schema::dropIfExists('fit_to_work_supervisors');
        Schema::dropIfExists('fit_to_work_next_actions');
        Schema::dropIfExists('fit_to_work_questions');
    }
};
