<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\FitToWorkCheck;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FitToWorkSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Admin User for Filament
        User::firstOrCreate(
            ['email' => 'admin@fittowork.com'],
            [
                'name' => 'HSE Officer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'paramedic@thriveni.co.id'],
            [
                'name' => 'Paramedic Site',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Realistic Employees
        $employeesData = [
            ['nik' => 'TIM-1001', 'name' => 'Bambang Sudarmono', 'gender' => 'L', 'age' => 38, 'department' => 'Mining Operation', 'position' => 'Operator Excavator PC2000', 'phone' => '081234567801'],
            ['nik' => 'TIM-1002', 'name' => 'Agus Priyono', 'gender' => 'L', 'age' => 34, 'department' => 'Mining Operation', 'position' => 'Driver Dump Truck Cat 777D', 'phone' => '081234567802'],
            ['nik' => 'TIM-1003', 'name' => 'Dedi Iskandar', 'gender' => 'L', 'age' => 41, 'department' => 'Mining Operation', 'position' => 'Operator Bulldozer D375A', 'phone' => '081234567803'],
            ['nik' => 'TIM-1004', 'name' => 'Rahmat Hidayat', 'gender' => 'L', 'age' => 29, 'department' => 'Mining Operation', 'position' => 'Driver Dump Truck Cat 777D', 'phone' => '081234567804'],
            ['nik' => 'TIM-1005', 'name' => 'Hendra Setiawan', 'gender' => 'L', 'age' => 32, 'department' => 'Mining Operation', 'position' => 'Operator Grader 16M', 'phone' => '081234567805'],
            ['nik' => 'TIM-1006', 'name' => 'Slamet Riyadi', 'gender' => 'L', 'age' => 45, 'department' => 'Plant & Workshop', 'position' => 'Senior Heavy Equipment Mechanic', 'phone' => '081234567806'],
            ['nik' => 'TIM-1007', 'name' => 'Ahmad Fauzi', 'gender' => 'L', 'age' => 27, 'department' => 'Plant & Workshop', 'position' => 'Auto Electrician', 'phone' => '081234567807'],
            ['nik' => 'TIM-1008', 'name' => 'Joko Susilo', 'gender' => 'L', 'age' => 36, 'department' => 'Plant & Workshop', 'position' => 'Welder Specialist', 'phone' => '081234567808'],
            ['nik' => 'TIM-1009', 'name' => 'Wahyu Hidayatullah', 'gender' => 'L', 'age' => 30, 'department' => 'Plant & Workshop', 'position' => 'Tyre Technician', 'phone' => '081234567809'],
            ['nik' => 'TIM-1010', 'name' => 'Yudi Pratama', 'gender' => 'L', 'age' => 33, 'department' => 'Hauling & Logistic', 'position' => 'Driver Trailer Lowboy', 'phone' => '081234567810'],
            ['nik' => 'TIM-1011', 'name' => 'Fajar Nugroho', 'gender' => 'L', 'age' => 28, 'department' => 'Hauling & Logistic', 'position' => 'Fuel Truck Operator', 'phone' => '081234567811'],
            ['nik' => 'TIM-1012', 'name' => 'Eko Prasetyo', 'gender' => 'L', 'age' => 35, 'department' => 'Hauling & Logistic', 'position' => 'Water Truck Operator', 'phone' => '081234567812'],
            ['nik' => 'TIM-1013', 'name' => 'Siti Nurhaliza', 'gender' => 'P', 'age' => 26, 'department' => 'HSE & Safety', 'position' => 'Safety Admin & Data Control', 'phone' => '081234567813'],
            ['nik' => 'TIM-1014', 'name' => 'dr. Arif Wicaksono', 'gender' => 'L', 'age' => 35, 'department' => 'HSE & Safety', 'position' => 'Doctor Site / Occupational Health', 'phone' => '081234567814'],
            ['nik' => 'TIM-1015', 'name' => 'Rini Anggraini', 'gender' => 'P', 'age' => 28, 'department' => 'HSE & Safety', 'position' => 'Paramedic Site', 'phone' => '081234567815'],
            ['nik' => 'TIM-1016', 'name' => 'Muhammad Ridwan', 'gender' => 'L', 'age' => 31, 'department' => 'Pit Engineering', 'position' => 'Mine Surveyor', 'phone' => '081234567816'],
            ['nik' => 'TIM-1017', 'name' => 'Dimas Wicaksono', 'gender' => 'L', 'age' => 27, 'department' => 'Pit Engineering', 'position' => 'Grade Controller', 'phone' => '081234567817'],
            ['nik' => 'TIM-1018', 'name' => 'Budi Santoso', 'gender' => 'L', 'age' => 39, 'department' => 'Mining Operation', 'position' => 'Pit Supervisor', 'phone' => '081234567818'],
            ['nik' => 'TIM-1019', 'name' => 'Doni Kusuma', 'gender' => 'L', 'age' => 29, 'department' => 'Mining Operation', 'position' => 'Operator Excavator ZX350', 'phone' => '081234567819'],
            ['nik' => 'TIM-1020', 'name' => 'Tri Wibowo', 'gender' => 'L', 'age' => 37, 'department' => 'Plant & Workshop', 'position' => 'Maintenance Planner', 'phone' => '081234567820'],
        ];

        $employees = [];
        foreach ($employeesData as $data) {
            $employees[] = Employee::updateOrCreate(['nik' => $data['nik']], $data);
        }

        // 3. Generate Fit to Work records for 2026 (Jan to Nov 2026)
        $examiners = [
            'Paramedic Rini Anggraini, A.Md.Kep',
            'dr. Arif Wicaksono (Site Medic)',
            'HSE Inspector Budi Pratama',
            'Safety Officer Siti Nurhaliza'
        ];

        $shifts = ['Shift 1 (Siang)', 'Shift 2 (Malam)'];

        // Generate data for sample days across months of 2026
        $dates = [];
        // Past months sample days:
        for ($m = 1; $m <= 10; $m++) {
            $monthStr = str_pad($m, 2, '0', STR_PAD_LEFT);
            $dates[] = "2026-{$monthStr}-05";
            $dates[] = "2026-{$monthStr}-15";
            $dates[] = "2026-{$monthStr}-25";
        }
        // Current month November 2026: everyday from 1st to 19th
        for ($d = 1; $d <= 19; $d++) {
            $dayStr = str_pad($d, 2, '0', STR_PAD_LEFT);
            $dates[] = "2026-11-{$dayStr}";
        }

        foreach ($dates as $dateStr) {
            $date = Carbon::parse($dateStr);
            // Each date, check a selection of employees (e.g. 10 to 18 employees)
            $sampleEmployees = collect($employees)->shuffle()->take(rand(10, 18));

            foreach ($sampleEmployees as $emp) {
                $shift = $shifts[array_rand($shifts)];
                $examiner = $examiners[array_rand($examiners)];

                // Probability of condition:
                // 82% FIT, 12% FIT_WITH_NOTE, 6% UNFIT
                $rand = rand(1, 100);

                if ($rand <= 82) {
                    // FIT
                    $sleep = rand(65, 85) / 10; // 6.5 - 8.5 hours
                    $systolic = rand(110, 128);
                    $diastolic = rand(70, 84);
                    $temp = rand(362, 368) / 10;
                    $pulse = rand(68, 85);

                    FitToWorkCheck::create([
                        'employee_id' => $emp->id,
                        'check_date' => $date->format('Y-m-d'),
                        'shift' => $shift,
                        'sleep_hours' => $sleep,
                        'wake_up_time' => $shift === 'Shift 1 (Siang)' ? '04:30:00' : '16:00:00',
                        'is_feeling_sick' => false,
                        'is_taking_medication' => false,
                        'alcohol_consumed' => false,
                        'has_family_problem' => false,
                        'blood_pressure_systolic' => $systolic,
                        'blood_pressure_diastolic' => $diastolic,
                        'pulse_rate' => $pulse,
                        'temperature' => $temp,
                        'fatigue_test_passed' => true,
                        'status' => 'FIT',
                        'notes' => 'Kondisi fisik prima, tanda vital dalam batas normal. Layak bekerja.',
                        'action_taken' => 'Diizinkan bekerja sesuai shift.',
                        'examiner_name' => $examiner,
                    ]);
                } elseif ($rand <= 94) {
                    // FIT WITH NOTE
                    $sleep = rand(50, 58) / 10; // 5.0 - 5.8 hours
                    $systolic = rand(130, 142);
                    $diastolic = rand(86, 92);
                    $temp = rand(366, 373) / 10;
                    $pulse = rand(80, 92);
                    $isSick = (rand(1, 10) > 6);
                    $sickSymptoms = $isSick ? 'Flu ringan / sedikit pusing' : null;
                    $isMeds = (rand(1, 10) > 7);
                    $medName = $isMeds ? 'Vitamin C & Paracetamol' : null;

                    FitToWorkCheck::create([
                        'employee_id' => $emp->id,
                        'check_date' => $date->format('Y-m-d'),
                        'shift' => $shift,
                        'sleep_hours' => $sleep,
                        'wake_up_time' => $shift === 'Shift 1 (Siang)' ? '05:00:00' : '16:30:00',
                        'is_feeling_sick' => $isSick,
                        'sick_symptoms' => $sickSymptoms,
                        'is_taking_medication' => $isMeds,
                        'medication_name' => $medName,
                        'alcohol_consumed' => false,
                        'has_family_problem' => false,
                        'blood_pressure_systolic' => $systolic,
                        'blood_pressure_diastolic' => $diastolic,
                        'pulse_rate' => $pulse,
                        'temperature' => $temp,
                        'fatigue_test_passed' => true,
                        'status' => 'FIT_WITH_NOTE',
                        'notes' => "Durasi tidur {$sleep} jam (kurang dari standar). Tensi {$systolic}/{$diastolic} mmHg.",
                        'action_taken' => 'Diizinkan bekerja dengan catatan: wajib istirahat peregangan 15 menit per 2 jam, evaluasi ulang tengah shift.',
                        'examiner_name' => $examiner,
                    ]);
                } else {
                    // UNFIT
                    $reasons = [
                        [
                            'sleep' => rand(30, 40) / 10,
                            'systolic' => rand(130, 145),
                            'diastolic' => rand(85, 95),
                            'temp' => 36.6,
                            'pulse' => rand(85, 100),
                            'sick' => false,
                            'sick_symp' => null,
                            'fatigue' => false,
                            'note' => 'Kelelahan ekstrem (fatigue), hanya tidur < 4 jam. Reaksi motorik lambat.',
                            'action' => 'DILARANG BEKERJA. Diberikan waktu istirahat di Mess minimal 5 jam sebelum evaluasi ulang.'
                        ],
                        [
                            'sleep' => 6.0,
                            'systolic' => rand(160, 175),
                            'diastolic' => rand(100, 110),
                            'temp' => 36.7,
                            'pulse' => rand(90, 105),
                            'sick' => true,
                            'sick_symp' => 'Pusing berputar, tengkuk berat',
                            'fatigue' => true,
                            'note' => 'Hipertensi berat (Grade 2). Tekanan darah membahayakan operasi alat berat.',
                            'action' => 'DILARANG BEKERJA. Dirujuk langsung ke Dokter Site / Poliklinik Satui.'
                        ],
                        [
                            'sleep' => 5.5,
                            'systolic' => 125,
                            'diastolic' => 82,
                            'temp' => rand(381, 389) / 10,
                            'pulse' => rand(95, 110),
                            'sick' => true,
                            'sick_symp' => 'Demam tinggi, menggigil, radang tenggorokan',
                            'fatigue' => false,
                            'note' => 'Demam akut / infeksi saluran napas atas.',
                            'action' => 'Diberikan Surat Izin Sakit (Surat Dokter). Istirahat di Mess / Klinik.'
                        ],
                    ];
                    $reason = $reasons[array_rand($reasons)];

                    FitToWorkCheck::create([
                        'employee_id' => $emp->id,
                        'check_date' => $date->format('Y-m-d'),
                        'shift' => $shift,
                        'sleep_hours' => $reason['sleep'],
                        'wake_up_time' => '05:30:00',
                        'is_feeling_sick' => $reason['sick'],
                        'sick_symptoms' => $reason['sick_symp'],
                        'is_taking_medication' => false,
                        'alcohol_consumed' => false,
                        'has_family_problem' => false,
                        'blood_pressure_systolic' => $reason['systolic'],
                        'blood_pressure_diastolic' => $reason['diastolic'],
                        'pulse_rate' => $reason['pulse'],
                        'temperature' => $reason['temp'],
                        'fatigue_test_passed' => $reason['fatigue'],
                        'status' => 'UNFIT',
                        'notes' => $reason['note'],
                        'action_taken' => $reason['action'],
                        'examiner_name' => $examiner,
                    ]);
                }
            }
        }
    }
}
