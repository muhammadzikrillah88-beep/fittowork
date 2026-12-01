<?php

namespace Database\Seeders;

use App\Models\FitToWorkCriteria;
use App\Models\FitToWorkNextAction;
use App\Models\FitToWorkQuestion;
use App\Models\FitToWorkSupervisor;
use Illuminate\Database\Seeder;

class FitToWorkMasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Pertanyaan Fit to Work (Standard Thriveni Mining)
        $questions = [
            [
                'question_code' => 'FTW-Q01',
                'question_indonesian' => 'Apakah Anda tidur/istirahat kurang dari 6 jam?',
                'question_english' => 'Did you sleep/rest less than 6 hours?',
                'question_type' => 'sleep',
                'options' => ['1 jam', '2 jam', '3 jam', '4 jam', '5 jam', 'Tidak tidur'],
                'placeholder' => null,
                'category' => 'FATIGUE',
                'is_mandatory_when_yes' => true,
                'risk_level' => 'FIT_WITH_NOTE',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question_code' => 'FTW-Q02',
                'question_indonesian' => 'Apakah Anda sedang mengkonsumsi obat yang dapat menyebabkan kantuk?',
                'question_english' => 'Are you currently taking medication that may cause drowsiness?',
                'question_type' => 'text',
                'options' => null,
                'placeholder' => 'Keterangan obat...',
                'category' => 'MEDICAL',
                'is_mandatory_when_yes' => true,
                'risk_level' => 'FIT_WITH_NOTE',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question_code' => 'FTW-Q03',
                'question_indonesian' => 'Apakah Anda Memiliki Masalah pribadi yang menganggu pekerjaan?',
                'question_english' => 'Do you have personal problems that interfere with work concentration?',
                'question_type' => 'text',
                'options' => null,
                'placeholder' => 'Keterangan masalah...',
                'category' => 'PSYCHOSOCIAL',
                'is_mandatory_when_yes' => true,
                'risk_level' => 'FIT_WITH_NOTE',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question_code' => 'FTW-Q04',
                'question_indonesian' => 'Apakah Anda sedang dalam masa pengobatan?',
                'question_english' => 'Are you currently undergoing medical treatment?',
                'question_type' => 'text',
                'options' => null,
                'placeholder' => 'Keterangan masa pengobatan...',
                'category' => 'MEDICAL',
                'is_mandatory_when_yes' => true,
                'risk_level' => 'FIT_WITH_NOTE',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question_code' => 'FTW-Q05',
                'question_indonesian' => 'Apakah Anda merasa tidak siap untuk bekerja (fatigue)?',
                'question_english' => 'Do you feel physically or mentally unfit to work (fatigue)?',
                'question_type' => 'text',
                'options' => null,
                'placeholder' => 'Keterangan keluhan fisik / fatigue...',
                'category' => 'FITNESS',
                'is_mandatory_when_yes' => true,
                'risk_level' => 'UNFIT',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($questions as $q) {
            FitToWorkQuestion::updateOrCreate(['question_code' => $q['question_code']], $q);
        }

        // 2. Master Tindak Lanjut / Next Actions
        $nextActions = [
            [
                'action_code' => 'ACT-MED-01',
                'action_name' => 'Istirahat 30-60 Menit di Ruang Medis & Tensi Ulang',
                'action_type' => 'REST',
                'severity_trigger' => 'ALL',
                'target_role' => 'Paramedic Site HSE',
                'description' => 'Pekerja diarahkan istirahat baring di klinik posko, minum air putih, dan dievaluasi tensi 30 menit kemudian.',
                'duration_minutes' => 30,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'action_code' => 'ACT-MED-02',
                'action_name' => 'Konsultasi & Pemeriksaan Dokter Site (Occupational Health)',
                'action_type' => 'MEDICAL_CHECK',
                'severity_trigger' => 'UNFIT',
                'target_role' => 'Doctor Site / Medic',
                'description' => 'Pemeriksaan klinis mendalam oleh Dokter Site untuk menentukan kelayakan kerja atau istirahat sakit.',
                'duration_minutes' => 45,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'action_code' => 'ACT-MED-03',
                'action_name' => 'Rujukan Medis ke RSUD / Faskes Terdekat Satui',
                'action_type' => 'REFERRAL',
                'severity_trigger' => 'UNFIT',
                'target_role' => 'Paramedic & Emergency Team',
                'description' => 'Evakuasi darurat atau rujukan menggunakan ambulans site ke fasilitas kesehatan rujukan untuk penanganan lanjutan.',
                'duration_minutes' => 120,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'action_code' => 'ACT-OPS-01',
                'action_name' => 'Penggantian Operator / Driver Cadangan (Re-assign Unit)',
                'action_type' => 'REASSIGNMENT',
                'severity_trigger' => 'UNFIT',
                'target_role' => 'Pit Supervisor Mining',
                'description' => 'Pengawas operasional menugaskan operator cadangan agar alat berat/unit tidak idle dan keselamatan kerja terjamin.',
                'duration_minutes' => 15,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'action_code' => 'ACT-SAF-01',
                'action_name' => 'Edukasi Manajemen Fatigue & Konseling Supervisor',
                'action_type' => 'COUNSELING',
                'severity_trigger' => 'FIT_WITH_NOTE',
                'target_role' => 'Safety Officer / Supervisor',
                'description' => 'Briefing khusus dan konseling terkait pola tidur dan pemecahan masalah agar tidak menurunkan fokus kerja.',
                'duration_minutes' => 20,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'action_code' => 'ACT-OPS-02',
                'action_name' => 'Kerja dengan Pengawasan Khusus (Close Monitoring by Supervisor)',
                'action_type' => 'MONITORING',
                'severity_trigger' => 'FIT_WITH_NOTE',
                'target_role' => 'Pengawas Lapangan (Supervisor)',
                'description' => 'Pekerja diizinkan beroperasi dengan pemantauan radio setiap 2 jam dan pemeriksaan fatigue di tengah shift.',
                'duration_minutes' => 240,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($nextActions as $act) {
            FitToWorkNextAction::updateOrCreate(['action_code' => $act['action_code']], $act);
        }

        // 3. Master Supervisor & Tenaga Medis
        $supervisors = [
            [
                'nik' => 'SPV-001',
                'name' => 'Budi Santoso',
                'position' => 'Pit Supervisor Mining',
                'department' => 'Mining Operation',
                'phone' => '081234567818',
                'email' => 'budi.santoso@thriveni.co.id',
                'site_code' => 'STC',
                'company_code' => 'TIM',
                'is_active' => true,
            ],
            [
                'nik' => 'SPV-002',
                'name' => 'Siti Nurhaliza',
                'position' => 'Safety Officer & Data Control',
                'department' => 'HSE & Safety',
                'phone' => '081234567813',
                'email' => 'siti.nurhaliza@thriveni.co.id',
                'site_code' => 'STC',
                'company_code' => 'TIM',
                'is_active' => true,
            ],
            [
                'nik' => 'SPV-003',
                'name' => 'dr. Arif Wicaksono',
                'position' => 'Doctor Site / Occupational Health',
                'department' => 'HSE & Occupational Health',
                'phone' => '081234567814',
                'email' => 'dr.arif@thriveni.co.id',
                'site_code' => 'STC',
                'company_code' => 'TIM',
                'is_active' => true,
            ],
            [
                'nik' => 'SPV-004',
                'name' => 'Tri Wibowo',
                'position' => 'Maintenance Planner Workshop',
                'department' => 'Plant & Workshop',
                'phone' => '081234567820',
                'email' => 'tri.wibowo@thriveni.co.id',
                'site_code' => 'STC',
                'company_code' => 'TIM',
                'is_active' => true,
            ],
            [
                'nik' => 'SPV-005',
                'name' => 'Paramedic Rini Anggraini',
                'position' => 'Paramedic Site HSE',
                'department' => 'HSE & Medical',
                'phone' => '081234567815',
                'email' => 'rini.anggraini@thriveni.co.id',
                'site_code' => 'STC',
                'company_code' => 'TIM',
                'is_active' => true,
            ],
            [
                'nik' => 'SPV-006',
                'name' => 'Hendra Setiawan',
                'position' => 'Hauling & Road Maintenance Supervisor',
                'department' => 'Hauling & Logistic',
                'phone' => '081234567805',
                'email' => 'hendra.setiawan@thriveni.co.id',
                'site_code' => 'STC',
                'company_code' => 'TIM',
                'is_active' => true,
            ],
        ];

        foreach ($supervisors as $spv) {
            FitToWorkSupervisor::updateOrCreate(['nik' => $spv['nik']], $spv);
        }

        // 4. Master Kriteria & Parameter Kebugaran Kerja
        $criteria = [
            [
                'criteria_code' => 'CRIT-BP-SYS',
                'name' => 'Tekanan Darah Sistolik',
                'category' => 'Tekanan Darah',
                'normal_min' => 100,
                'normal_max' => 120,
                'warning_min' => 121,
                'warning_max' => 139,
                'unfit_threshold' => '>= 160 mmHg atau < 90 mmHg (Hipotensi Berat)',
                'unit' => 'mmHg',
                'action_guideline' => 'Jika >= 140/90 mmHg istirahat 30 menit. Jika >= 160 mmHg pekerja wajib dinyatakan UNFIT.',
                'is_active' => true,
            ],
            [
                'criteria_code' => 'CRIT-BP-DIA',
                'name' => 'Tekanan Darah Diastolik',
                'category' => 'Tekanan Darah',
                'normal_min' => 60,
                'normal_max' => 80,
                'warning_min' => 81,
                'warning_max' => 89,
                'unfit_threshold' => '>= 100 mmHg atau < 60 mmHg',
                'unit' => 'mmHg',
                'action_guideline' => 'Hipertensi diastolik grade 2 (>= 100 mmHg) tidak diperbolehkan mengoperasikan alat berat.',
                'is_active' => true,
            ],
            [
                'criteria_code' => 'CRIT-SLEEP',
                'name' => 'Durasi Jam Tidur Sebelum Shift',
                'category' => 'Durasi Tidur',
                'normal_min' => 6.0,
                'normal_max' => 10.0,
                'warning_min' => 4.0,
                'warning_max' => 5.9,
                'unfit_threshold' => '<= 3.0 Jam atau Tidak Tidur',
                'unit' => 'Jam',
                'action_guideline' => 'Tidur 4-5 jam: FIT DENGAN CATATAN + pengawasan ketat. Tidur <= 3 jam: UNFIT (wajib tidur posko).',
                'is_active' => true,
            ],
            [
                'criteria_code' => 'CRIT-TEMP',
                'name' => 'Suhu Tubuh (Body Temperature)',
                'category' => 'Suhu Tubuh',
                'normal_min' => 36.0,
                'normal_max' => 37.3,
                'warning_min' => 37.4,
                'warning_max' => 37.9,
                'unfit_threshold' => '>= 38.0 °C (Demam/Febris Akut)',
                'unit' => '°C',
                'action_guideline' => 'Suhu >= 38.0 °C pekerja tidak boleh masuk pit tambang dan segera dirujuk ke klinik.',
                'is_active' => true,
            ],
            [
                'criteria_code' => 'CRIT-PULSE',
                'name' => 'Denyut Nadi Istirahat (Pulse Rate)',
                'category' => 'Denyut Nadi',
                'normal_min' => 60,
                'normal_max' => 90,
                'warning_min' => 91,
                'warning_max' => 100,
                'unfit_threshold' => '> 110 bpm (Takikardia) atau < 50 bpm (Bradikardia)',
                'unit' => 'bpm',
                'action_guideline' => 'Istirahat 15 menit, jika nadi tetap > 100 bpm lakukan evaluasi EKG/konsultasi dokter.',
                'is_active' => true,
            ],
        ];

        foreach ($criteria as $crit) {
            FitToWorkCriteria::updateOrCreate(['criteria_code' => $crit['criteria_code']], $crit);
        }
    }
}
