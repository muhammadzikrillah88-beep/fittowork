<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\FitToWorkCheck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FitToWorkTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_root_redirects_to_fittowork(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/fittowork');
    }

    public function test_fittowork_index_renders_successfully(): void
    {
        $response = $this->get('/fittowork');
        $response->assertStatus(200);
        $response->assertSee('Fit to Work');
        $response->assertSee('Pemeriksaan Kesiapan Kerja');
    }

    public function test_dashboard_with_year_parameter(): void
    {
        $response = $this->get('/dashboard/fittowork?year=2026');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Kesiapan Kerja (Fit to Work) — Tahun 2026');
        $response->assertSee('Tingkat Layak (FIT)');
    }

    public function test_daily_form_renders_successfully(): void
    {
        $response = $this->get('/fittowork/daily');
        $response->assertStatus(200);
        $response->assertSee('Fit To Work');
        $response->assertSee('Assessment Mandiri Kesehatan', false);
        $response->assertSee('Pernyataan Kejujuran (Honesty Clause)', false);
    }

    public function test_daily_form_submission_creates_record_and_redirects(): void
    {
        $employee = Employee::first();

        $data = [
            'employee_id' => $employee->id,
            'check_date' => '2026-11-19',
            'shift' => 'Shift 1 (Siang)',
            'sleep_hours' => 7.5,
            'wake_up_time' => '05:00',
            'is_feeling_sick' => 0,
            'is_taking_medication' => 0,
            'alcohol_consumed' => 0,
            'has_family_problem' => 0,
            'blood_pressure_systolic' => 120,
            'blood_pressure_diastolic' => 80,
            'pulse_rate' => 72,
            'temperature' => 36.5,
            'fatigue_test_passed' => 1,
            'examiner_name' => 'Paramedic Site Test',
        ];

        $response = $this->post('/fittowork/daily', $data);
        $response->assertSessionHas('success');

        $latestCheck = FitToWorkCheck::latest('id')->first();
        $this->assertNotNull($latestCheck);
        $this->assertEquals($employee->id, $latestCheck->employee_id);
        $this->assertEquals('FIT', $latestCheck->status);

        $response->assertRedirect(route('fittowork.clearance', $latestCheck->id));
    }

    public function test_report_page_renders_successfully(): void
    {
        $response = $this->get('/fittowork/report');
        $response->assertStatus(200);
        $response->assertSee('LAPORAN KEPATUHAN FIT TO WORK');
    }

    public function test_report_export_csv(): void
    {
        $response = $this->get('/fittowork/report/export');
        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-disposition'), 'attachment'));
    }

    public function test_filament_login_page_renders(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
    }

    public function test_master_overview_page_renders_successfully(): void
    {
        $response = $this->get('/fittowork/master');
        $response->assertStatus(200);
        $response->assertSee('Master Data Fit to Work');
        $response->assertSee('Pertanyaan Assessment');
        $response->assertSee('Tindak Lanjut (Next Action)');
    }

    public function test_master_questions_page_renders_and_can_create(): void
    {
        $response = $this->get('/fittowork/master/questions');
        $response->assertStatus(200);
        $response->assertSee('Master Pertanyaan Assessment');

        $postData = [
            'question_code' => 'FTW-TEST-01',
            'question_indonesian' => 'Apakah Anda merasa bugar hari ini?',
            'question_english' => 'Do you feel fit today?',
            'question_type' => 'boolean',
            'category' => 'FITNESS',
            'risk_level' => 'FIT_WITH_NOTE',
            'sort_order' => 10,
            'is_mandatory_when_yes' => 1,
            'is_active' => 1,
        ];

        $postResponse = $this->post('/fittowork/master/questions', $postData);
        $postResponse->assertSessionHas('success');
        $this->assertDatabaseHas('fit_to_work_questions', ['question_code' => 'FTW-TEST-01']);
    }

    public function test_master_next_actions_page_renders(): void
    {
        $response = $this->get('/fittowork/master/next-actions');
        $response->assertStatus(200);
        $response->assertSee('Master Tindak Lanjut (Next Action)');
        $response->assertSee('ACT-MED-01');
    }

    public function test_master_supervisors_page_renders(): void
    {
        $response = $this->get('/fittowork/master/supervisors');
        $response->assertStatus(200);
        $response->assertSee('Master Pengawas & Paramedis');
        $response->assertSee('Budi Santoso');
    }

    public function test_master_criteria_page_renders(): void
    {
        $response = $this->get('/fittowork/master/criteria');
        $response->assertStatus(200);
        $response->assertSee('Master Parameter Kebugaran');
        $response->assertSee('Tekanan Darah Sistolik');
    }
}
