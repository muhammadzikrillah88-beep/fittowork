<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FitToWorkCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_no',
        'employee_id',
        'check_date',
        'shift',
        'sleep_hours',
        'wake_up_time',
        'is_feeling_sick',
        'sick_symptoms',
        'is_taking_medication',
        'medication_name',
        'alcohol_consumed',
        'has_family_problem',
        'blood_pressure_systolic',
        'blood_pressure_diastolic',
        'pulse_rate',
        'temperature',
        'fatigue_test_passed',
        'status',
        'notes',
        'action_taken',
        'examiner_name',
        'supervisor',
    ];

    protected $casts = [
        'check_date' => 'date',
        'sleep_hours' => 'float',
        'is_feeling_sick' => 'boolean',
        'is_taking_medication' => 'boolean',
        'alcohol_consumed' => 'boolean',
        'has_family_problem' => 'boolean',
        'fatigue_test_passed' => 'boolean',
        'temperature' => 'float',
        'blood_pressure_systolic' => 'integer',
        'blood_pressure_diastolic' => 'integer',
        'pulse_rate' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Helper to auto-evaluate fit status based on mining HSE guidelines
     */
    public static function evaluateStatus(array $data): array
    {
        $status = 'FIT';
        $notes = [];
        $action = 'Diizinkan bekerja sesuai shift.';

        $sleep = floatval($data['sleep_hours'] ?? 7);
        $systolic = intval($data['blood_pressure_systolic'] ?? 120);
        $diastolic = intval($data['blood_pressure_diastolic'] ?? 80);
        $temp = floatval($data['temperature'] ?? 36.5);
        $isSick = !empty($data['is_feeling_sick']);
        $isMeds = !empty($data['is_taking_medication']);
        $alcohol = !empty($data['alcohol_consumed']);
        $fatiguePassed = !isset($data['fatigue_test_passed']) || !empty($data['fatigue_test_passed']);

        // Check severe criteria (UNFIT)
        if ($alcohol) {
            $status = 'UNFIT';
            $notes[] = 'Terindikasi konsumsi alkohol dalam 24 jam terakhir.';
            $action = 'DILARANG BEKERJA. Lapor ke HRD dan Pengawas K3.';
        } elseif (!$fatiguePassed) {
            $status = 'UNFIT';
            $notes[] = 'Gagal tes kelelahan fisik / reaksi lambat.';
            $action = 'Diberikan waktu istirahat dan pemeriksaan lanjutan di klinik.';
        } elseif ($systolic >= 160 || $diastolic >= 100) {
            $status = 'UNFIT';
            $notes[] = "Hipertensi Derajat 2 ({$systolic}/{$diastolic} mmHg).";
            $action = 'Rujuk segera ke Klinik Site.';
        } elseif ($temp >= 38.0) {
            $status = 'UNFIT';
            $notes[] = "Demam tinggi ({$temp}°C).";
            $action = 'Dilarang bekerja, periksa ke poliklinik.';
        } elseif ($sleep < 4.0) {
            $status = 'UNFIT';
            $notes[] = "Kurang tidur parah ({$sleep} jam). Resiko fatigue tinggi.";
            $action = 'Wajib tidur minimal 4 jam sebelum evaluasi ulang.';
        }
        // Check moderate criteria (FIT_WITH_NOTE)
        elseif ($status === 'FIT') {
            if ($sleep >= 4.0 && $sleep < 6.0) {
                $status = 'FIT_WITH_NOTE';
                $notes[] = "Tidur {$sleep} jam (kurang dari standar 6 jam).";
                $action = 'Diizinkan bekerja dengan pengawasan berkala & istirahat peregangan per 2 jam.';
            }

            if ($systolic >= 140 || $diastolic >= 90) {
                $status = 'FIT_WITH_NOTE';
                $notes[] = "Tekanan darah pra-hipertensi ({$systolic}/{$diastolic} mmHg).";
                $action = 'Cek tensi ulang tengah shift.';
            }

            if ($isMeds) {
                $status = 'FIT_WITH_NOTE';
                $notes[] = 'Mengonsumsi obat. Pastikan bukan golongan obat sedatif/mengantuk.';
            }

            if ($isSick) {
                $status = 'FIT_WITH_NOTE';
                $notes[] = 'Ada keluhan ringan (' . ($data['sick_symptoms'] ?? 'gejala ringan') . ').';
            }
        }

        return [
            'status' => $status,
            'notes' => implode(' | ', $notes),
            'action_taken' => $action,
        ];
    }
}
