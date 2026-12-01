<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FitToWorkCheck;
use App\Models\FitToWorkQuestion;
use App\Models\FitToWorkSupervisor;
use App\Models\FitToWorkCriteria;
use App\Models\FitToWorkNextAction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FitToWorkController extends Controller
{
    /**
     * http://localhost:8000/fittowork
     * Main overview and records list
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $shift = $request->input('shift');
        $department = $request->input('department');
        $date = $request->input('date');

        $query = FitToWorkCheck::with('employee')->latest('check_date')->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('employee', function ($eq) use ($search) {
                    $eq->where('name', 'like', "%{$search}%")
                       ->orWhere('nik', 'like', "%{$search}%")
                       ->orWhere('position', 'like', "%{$search}%");
                })->orWhere('examiner_name', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($shift) {
            $query->where('shift', $shift);
        }

        if ($department) {
            $query->whereHas('employee', function ($eq) use ($department) {
                $eq->where('department', $department);
            });
        }

        if ($date) {
            $query->whereDate('check_date', $date);
        }

        $records = $query->paginate(15)->withQueryString();

        // Calculate KPI Stats
        $today = Carbon::today()->format('Y-m-d');
        $todayTotal = FitToWorkCheck::whereDate('check_date', $today)->count();
        $todayFit = FitToWorkCheck::whereDate('check_date', $today)->where('status', 'FIT')->count();
        $todayNote = FitToWorkCheck::whereDate('check_date', $today)->where('status', 'FIT_WITH_NOTE')->count();
        $todayUnfit = FitToWorkCheck::whereDate('check_date', $today)->where('status', 'UNFIT')->count();
        $totalAllTime = FitToWorkCheck::count();
        $totalEmployees = Employee::where('is_active', true)->count();

        $departments = Employee::select('department')->distinct()->pluck('department');

        return view('fittowork.index', compact(
            'records',
            'todayTotal',
            'todayFit',
            'todayNote',
            'todayUnfit',
            'totalAllTime',
            'totalEmployees',
            'departments',
            'search',
            'status',
            'shift',
            'department',
            'date'
        ));
    }

    /**
     * http://localhost:8000/dashboard/fittowork?year=2026
     * Dedicated HSE Dashboard with Year Filter
     */
    public function dashboard(Request $request)
    {
        $year = (int) $request->input('year', 2026);
        if ($year < 2020 || $year > 2030) {
            $year = 2026;
        }

        $yearQuery = FitToWorkCheck::whereYear('check_date', $year);

        $totalYear = (clone $yearQuery)->count();
        $fitCount = (clone $yearQuery)->where('status', 'FIT')->count();
        $noteCount = (clone $yearQuery)->where('status', 'FIT_WITH_NOTE')->count();
        $unfitCount = (clone $yearQuery)->where('status', 'UNFIT')->count();

        $fitRate = $totalYear > 0 ? round(($fitCount / $totalYear) * 100, 1) : 0;
        $noteRate = $totalYear > 0 ? round(($noteCount / $totalYear) * 100, 1) : 0;
        $unfitRate = $totalYear > 0 ? round(($unfitCount / $totalYear) * 100, 1) : 0;

        $avgSleep = (clone $yearQuery)->avg('sleep_hours');
        $avgSleep = $avgSleep ? round($avgSleep, 1) : 7.0;

        $hypertensionCount = (clone $yearQuery)
            ->where(function ($q) {
                $q->where('blood_pressure_systolic', '>=', 140)
                  ->orWhere('blood_pressure_diastolic', '>=', 90);
            })->count();

        $fatigueCount = (clone $yearQuery)
            ->where(function ($q) {
                $q->where('fatigue_test_passed', false)
                  ->orWhere('sleep_hours', '<', 5.0);
            })->count();

        // Monthly Breakdown for Chart (Jan - Dec)
        $monthlyData = [];
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($m = 1; $m <= 12; $m++) {
            $mFit = FitToWorkCheck::whereYear('check_date', $year)->whereMonth('check_date', $m)->where('status', 'FIT')->count();
            $mNote = FitToWorkCheck::whereYear('check_date', $year)->whereMonth('check_date', $m)->where('status', 'FIT_WITH_NOTE')->count();
            $mUnfit = FitToWorkCheck::whereYear('check_date', $year)->whereMonth('check_date', $m)->where('status', 'UNFIT')->count();
            
            $monthlyData[] = [
                'month' => $monthLabels[$m - 1],
                'fit' => $mFit,
                'note' => $mNote,
                'unfit' => $mUnfit,
                'total' => $mFit + $mNote + $mUnfit,
            ];
        }

        // Department Breakdown
        $deptStats = DB::table('fit_to_work_checks')
            ->join('employees', 'fit_to_work_checks.employee_id', '=', 'employees.id')
            ->whereYear('fit_to_work_checks.check_date', $year)
            ->select(
                'employees.department',
                DB::raw('count(*) as total'),
                DB::raw("sum(case when fit_to_work_checks.status = 'FIT' then 1 else 0 end) as fit_count"),
                DB::raw("sum(case when fit_to_work_checks.status = 'FIT_WITH_NOTE' then 1 else 0 end) as note_count"),
                DB::raw("sum(case when fit_to_work_checks.status = 'UNFIT' then 1 else 0 end) as unfit_count")
            )
            ->groupBy('employees.department')
            ->orderByDesc('total')
            ->get();

        // Shift Stats
        $shiftStats = DB::table('fit_to_work_checks')
            ->whereYear('check_date', $year)
            ->select(
                'shift',
                DB::raw('count(*) as total'),
                DB::raw("sum(case when status = 'FIT' then 1 else 0 end) as fit_count"),
                DB::raw("sum(case when status = 'UNFIT' then 1 else 0 end) as unfit_count"),
                DB::raw('avg(sleep_hours) as avg_sleep')
            )
            ->groupBy('shift')
            ->get();

        // Recent Unfit / Critical Cases
        $recentUnfit = FitToWorkCheck::with('employee')
            ->whereYear('check_date', $year)
            ->where('status', 'UNFIT')
            ->latest('check_date')
            ->take(6)
            ->get();

        return view('fittowork.dashboard', compact(
            'year',
            'totalYear',
            'fitCount',
            'noteCount',
            'unfitCount',
            'fitRate',
            'noteRate',
            'unfitRate',
            'avgSleep',
            'hypertensionCount',
            'fatigueCount',
            'monthlyData',
            'deptStats',
            'shiftStats',
            'recentUnfit'
        ));
    }

    /**
     * https://thriveni.co.id/fittowork/daily or http://localhost:8000/fittowork/daily
     * Daily check-in form for employees and medics
     */
    public function daily()
    {
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        $today = Carbon::today()->format('Y-m-d');
        
        // Default shift based on current time
        $hour = Carbon::now()->hour;
        $defaultShift = ($hour >= 6 && $hour < 18) ? 'Shift 1' : 'Shift 2';

        // Auto transaction code format TIM/HSE/FTW/xxxxxx matching Thriveni Davai
        $transactionNo = 'TIM/HSE/FTW/' . rand(100000, 999999);

        // List of supervisors from Master
        $masterSupervisors = FitToWorkSupervisor::where('is_active', true)->orderBy('name')->get();
        if ($masterSupervisors->isNotEmpty()) {
            $supervisors = $masterSupervisors->map(function ($s) {
                return "{$s->name} - {$s->position}";
            })->toArray();
        } else {
            $supervisors = [
                'Budi Santoso - Pit Supervisor Mining',
                'Siti Nurhaliza - Safety Officer & Data Control',
                'dr. Arif Wicaksono - Doctor Site / Occupational Health',
                'Tri Wibowo - Maintenance Planner Workshop',
                'Paramedic Rini Anggraini - Paramedic Site HSE',
            ];
        }

        // Standard questions from Thriveni Fit To Work
        $questions = [
            [
                'id' => 1,
                'text' => 'Apakah Anda tidur/istirahat kurang dari 6 jam?',
                'type' => 'sleep',
                'options' => ['1 jam', '2 jam', '3 jam', '4 jam', '5 jam', 'Tidak tidur']
            ],
            [
                'id' => 2,
                'text' => 'Apakah Anda sedang mengkonsumsi obat yang dapat menyebabkan kantuk?',
                'type' => 'text',
                'placeholder' => 'Keterangan obat...'
            ],
            [
                'id' => 3,
                'text' => 'Apakah Anda Memiliki Masalah pribadi yang menganggu pekerjaan?',
                'type' => 'text',
                'placeholder' => 'Keterangan...'
            ],
            [
                'id' => 4,
                'text' => 'Apakah Anda sedang dalam masa pengobatan?',
                'type' => 'text',
                'placeholder' => 'Keterangan masa pengobatan...'
            ],
            [
                'id' => 5,
                'text' => 'Apakah Anda merasa tidak siap untuk bekerja (fatigue)?',
                'type' => 'text',
                'placeholder' => 'Keterangan keluhan fisik / fatigue...'
            ],
        ];

        // Recent checks done today
        $todayChecks = FitToWorkCheck::with('employee')
            ->whereDate('check_date', $today)
            ->latest()
            ->take(8)
            ->get();

        return view('fittowork.daily', compact(
            'employees',
            'today',
            'defaultShift',
            'transactionNo',
            'supervisors',
            'questions',
            'todayChecks'
        ));
    }

    /**
     * Handle submission from Daily Fit To Work Form
     */
    public function storeDaily(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'check_date' => 'required|date',
            'shift' => 'required|string',
            'supervisor' => 'nullable|string',
            'transaction_no' => 'nullable|string',
            'sleep_hours' => 'nullable|numeric|min:0|max:24',
            'wake_up_time' => 'nullable',
            'is_feeling_sick' => 'nullable|boolean',
            'sick_symptoms' => 'nullable|string',
            'is_taking_medication' => 'nullable|boolean',
            'medication_name' => 'nullable|string',
            'alcohol_consumed' => 'nullable|boolean',
            'has_family_problem' => 'nullable|boolean',
            'blood_pressure_systolic' => 'nullable|integer|min:60|max:260',
            'blood_pressure_diastolic' => 'nullable|integer|min:40|max:180',
            'pulse_rate' => 'nullable|integer|min:40|max:180',
            'temperature' => 'nullable|numeric|min:34|max:43',
            'fatigue_test_passed' => 'nullable|boolean',
            'examiner_name' => 'nullable|string|max:255',
            // Answers from 5 Thriveni Questions
            'q1_sleep' => 'nullable|string',
            'q1_answer' => 'nullable|string',
            'q2_answer' => 'nullable|string',
            'q2_notes' => 'nullable|string',
            'q3_answer' => 'nullable|string',
            'q3_notes' => 'nullable|string',
            'q4_answer' => 'nullable|string',
            'q4_notes' => 'nullable|string',
            'q5_answer' => 'nullable|string',
            'q5_notes' => 'nullable|string',
        ]);

        // Process Thriveni 5 questions
        $q1 = $request->input('q1_answer', 'NO');
        $q2 = $request->input('q2_answer', 'NO');
        $q3 = $request->input('q3_answer', 'NO');
        $q4 = $request->input('q4_answer', 'NO');
        $q5 = $request->input('q5_answer', 'NO');

        // Sleep duration calculation
        if ($q1 === 'YES') {
            $sleepSelected = $request->input('q1_sleep', '5 jam');
            if (str_contains($sleepSelected, 'Tidak tidur')) {
                $sleepHours = 0.0;
            } else {
                preg_match('/\d+/', $sleepSelected, $m);
                $sleepHours = !empty($m[0]) ? (float)$m[0] : 4.0;
            }
        } else {
            $sleepHours = (float)($request->input('sleep_hours', 7.5));
        }

        $isTakingMeds = ($q2 === 'YES') || $request->boolean('is_taking_medication');
        $medName = $request->input('q2_notes') ?: $request->input('medication_name');

        $hasProblem = ($q3 === 'YES') || $request->boolean('has_family_problem');
        
        $isSick = ($q4 === 'YES') || $request->boolean('is_feeling_sick');
        $sickNotes = $request->input('q4_notes') ?: $request->input('sick_symptoms');

        $isFatigue = ($q5 === 'YES');
        $fatiguePassed = !$isFatigue && ($request->has('fatigue_test_passed') ? $request->boolean('fatigue_test_passed') : true);

        $systolic = (int)($request->input('blood_pressure_systolic', 120));
        $diastolic = (int)($request->input('blood_pressure_diastolic', 80));
        $temperature = (float)($request->input('temperature', 36.5));
        $pulse = (int)($request->input('pulse_rate', 76));

        $dataForEval = [
            'sleep_hours' => $sleepHours,
            'blood_pressure_systolic' => $systolic,
            'blood_pressure_diastolic' => $diastolic,
            'temperature' => $temperature,
            'is_feeling_sick' => $isSick,
            'sick_symptoms' => $sickNotes,
            'is_taking_medication' => $isTakingMeds,
            'alcohol_consumed' => $request->boolean('alcohol_consumed'),
            'fatigue_test_passed' => $fatiguePassed,
        ];

        $evaluation = FitToWorkCheck::evaluateStatus($dataForEval);

        $check = FitToWorkCheck::create([
            'transaction_no' => $request->input('transaction_no') ?: ('TIM/HSE/FTW/' . rand(100000, 999999)),
            'employee_id' => $validated['employee_id'],
            'check_date' => $validated['check_date'],
            'shift' => $validated['shift'],
            'supervisor' => $request->input('supervisor', 'Budi Santoso - Pit Supervisor Mining'),
            'sleep_hours' => $sleepHours,
            'wake_up_time' => $request->input('wake_up_time', '04:30:00'),
            'is_feeling_sick' => $isSick,
            'sick_symptoms' => $sickNotes,
            'is_taking_medication' => $isTakingMeds,
            'medication_name' => $medName,
            'alcohol_consumed' => $request->boolean('alcohol_consumed'),
            'has_family_problem' => $hasProblem,
            'blood_pressure_systolic' => $systolic,
            'blood_pressure_diastolic' => $diastolic,
            'pulse_rate' => $pulse,
            'temperature' => $temperature,
            'fatigue_test_passed' => $fatiguePassed,
            'status' => $evaluation['status'],
            'notes' => $evaluation['notes'] ?: ($request->input('notes') ?: 'Pemeriksaan mandiri & medis selesai. Kondisi siap beroperasi.'),
            'action_taken' => $evaluation['action_taken'],
            'examiner_name' => $request->input('examiner_name', 'Paramedic Rini Anggraini, A.Md.Kep'),
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'record' => $check->load('employee'),
                'redirect' => route('fittowork.clearance', $check->id)
            ]);
        }

        return redirect()->route('fittowork.clearance', $check->id)
            ->with('success', "Data Fit To Work berhasil dicatat! Status: {$check->status}")
            ->with('submitted_check', $check->load('employee'));
    }

    /**
     * http://localhost:8000/fittowork/report
     * Comprehensive HSE Compliance & Audit Report
     */
    public function report(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $department = $request->input('department');
        $shift = $request->input('shift');
        $status = $request->input('status');

        $query = FitToWorkCheck::with('employee')
            ->whereBetween('check_date', [$startDate, $endDate]);

        if ($department) {
            $query->whereHas('employee', function ($q) use ($department) {
                $q->where('department', $department);
            });
        }

        if ($shift) {
            $query->where('shift', $shift);
        }

        if ($status) {
            $query->where('status', $status);
        }

        // Summary Statistics for the filtered period
        $totalRecords = (clone $query)->count();
        $fitCount = (clone $query)->where('status', 'FIT')->count();
        $noteCount = (clone $query)->where('status', 'FIT_WITH_NOTE')->count();
        $unfitCount = (clone $query)->where('status', 'UNFIT')->count();

        $complianceRate = $totalRecords > 0 ? round((($fitCount + $noteCount) / $totalRecords) * 100, 1) : 0;

        $records = $query->orderBy('check_date', 'desc')->orderBy('id', 'desc')->paginate(25)->withQueryString();

        $departments = Employee::select('department')->distinct()->pluck('department');

        return view('fittowork.report', compact(
            'records',
            'startDate',
            'endDate',
            'department',
            'shift',
            'status',
            'totalRecords',
            'fitCount',
            'noteCount',
            'unfitCount',
            'complianceRate',
            'departments'
        ));
    }

    /**
     * Export Report to CSV / Excel
     */
    public function exportReport(Request $request): StreamedResponse
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $department = $request->input('department');
        $shift = $request->input('shift');
        $status = $request->input('status');

        $query = FitToWorkCheck::with('employee')
            ->whereBetween('check_date', [$startDate, $endDate]);

        if ($department) {
            $query->whereHas('employee', function ($q) use ($department) {
                $q->where('department', $department);
            });
        }
        if ($shift) {
            $query->where('shift', $shift);
        }
        if ($status) {
            $query->where('status', $status);
        }

        $records = $query->orderBy('check_date', 'asc')->get();

        $fileName = 'HSE_Fit_To_Work_Report_' . Carbon::now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($handle, [
                'No', 'Tanggal', 'NIK', 'Nama Karyawan', 'Departemen', 'Jabatan',
                'Shift', 'Durasi Tidur (Jam)', 'Tensi Darah', 'Nadi (bpm)', 'Suhu (°C)',
                'Tes Kelelahan', 'Status Kelayakan', 'Catatan HSE', 'Tindakan', 'Pemeriksa'
            ]);

            $i = 1;
            foreach ($records as $r) {
                fputcsv($handle, [
                    $i++,
                    $r->check_date->format('Y-m-d'),
                    $r->employee->nik ?? '-',
                    $r->employee->name ?? '-',
                    $r->employee->department ?? '-',
                    $r->employee->position ?? '-',
                    $r->shift,
                    $r->sleep_hours,
                    "{$r->blood_pressure_systolic}/{$r->blood_pressure_diastolic}",
                    $r->pulse_rate,
                    $r->temperature,
                    $r->fatigue_test_passed ? 'Lolos' : 'Gagal',
                    $r->status,
                    $r->notes,
                    $r->action_taken,
                    $r->examiner_name,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Printable Clearance Slip
     */
    public function clearance($id)
    {
        $check = FitToWorkCheck::with('employee')->findOrFail($id);
        return view('fittowork.clearance', compact('check'));
    }
}
