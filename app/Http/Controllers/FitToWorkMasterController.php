<?php

namespace App\Http\Controllers;

use App\Models\FitToWorkCriteria;
use App\Models\FitToWorkNextAction;
use App\Models\FitToWorkQuestion;
use App\Models\FitToWorkSupervisor;
use App\Models\Employee;
use Illuminate\Http\Request;

class FitToWorkMasterController extends Controller
{
    /**
     * Master Center Overview
     * http://localhost:8000/fittowork/master
     */
    public function index()
    {
        $totalQuestions = FitToWorkQuestion::count();
        $activeQuestions = FitToWorkQuestion::where('is_active', true)->count();

        $totalActions = FitToWorkNextAction::count();
        $activeActions = FitToWorkNextAction::where('is_active', true)->count();

        $totalSupervisors = FitToWorkSupervisor::count();
        $activeSupervisors = FitToWorkSupervisor::where('is_active', true)->count();

        $totalCriteria = FitToWorkCriteria::count();
        $activeCriteria = FitToWorkCriteria::where('is_active', true)->count();

        $totalEmployees = Employee::count();

        return view('fittowork.master.index', compact(
            'totalQuestions',
            'activeQuestions',
            'totalActions',
            'activeActions',
            'totalSupervisors',
            'activeSupervisors',
            'totalCriteria',
            'activeCriteria',
            'totalEmployees'
        ));
    }

    /* -------------------------------------------------------------
     * 1. MASTER QUESTIONS
     * -----------------------------------------------------------*/
    public function questions()
    {
        $questions = FitToWorkQuestion::orderBy('sort_order')->get();
        return view('fittowork.master.questions', compact('questions'));
    }

    public function storeQuestion(Request $request)
    {
        $validated = $request->validate([
            'question_code' => 'required|string|max:50|unique:fit_to_work_questions,question_code',
            'question_indonesian' => 'required|string',
            'question_english' => 'nullable|string',
            'question_type' => 'required|string',
            'category' => 'required|string',
            'risk_level' => 'required|string',
            'sort_order' => 'required|integer',
            'placeholder' => 'nullable|string',
            'options_raw' => 'nullable|string',
            'is_mandatory_when_yes' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $options = null;
        if (!empty($validated['options_raw'])) {
            $options = array_map('trim', explode(',', $validated['options_raw']));
        }

        FitToWorkQuestion::create([
            'question_code' => $validated['question_code'],
            'question_indonesian' => $validated['question_indonesian'],
            'question_english' => $validated['question_english'] ?? null,
            'question_type' => $validated['question_type'],
            'category' => $validated['category'],
            'risk_level' => $validated['risk_level'],
            'sort_order' => $validated['sort_order'],
            'placeholder' => $validated['placeholder'] ?? null,
            'options' => $options,
            'is_mandatory_when_yes' => $request->boolean('is_mandatory_when_yes'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('fittowork.master.questions')->with('success', 'Pertanyaan Fit to Work berhasil ditambahkan.');
    }

    public function updateQuestion(Request $request, $id)
    {
        $question = FitToWorkQuestion::findOrFail($id);

        $validated = $request->validate([
            'question_code' => "required|string|max:50|unique:fit_to_work_questions,question_code,{$id}",
            'question_indonesian' => 'required|string',
            'question_english' => 'nullable|string',
            'question_type' => 'required|string',
            'category' => 'required|string',
            'risk_level' => 'required|string',
            'sort_order' => 'required|integer',
            'placeholder' => 'nullable|string',
            'options_raw' => 'nullable|string',
        ]);

        $options = null;
        if (!empty($validated['options_raw'])) {
            $options = array_map('trim', explode(',', $validated['options_raw']));
        }

        $question->update([
            'question_code' => $validated['question_code'],
            'question_indonesian' => $validated['question_indonesian'],
            'question_english' => $validated['question_english'] ?? null,
            'question_type' => $validated['question_type'],
            'category' => $validated['category'],
            'risk_level' => $validated['risk_level'],
            'sort_order' => $validated['sort_order'],
            'placeholder' => $validated['placeholder'] ?? null,
            'options' => $options,
            'is_mandatory_when_yes' => $request->boolean('is_mandatory_when_yes'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('fittowork.master.questions')->with('success', 'Pertanyaan Fit to Work berhasil diperbarui.');
    }

    public function toggleQuestion($id)
    {
        $question = FitToWorkQuestion::findOrFail($id);
        $question->is_active = !$question->is_active;
        $question->save();

        return redirect()->back()->with('success', "Status pertanyaan {$question->question_code} berhasil diubah.");
    }

    public function deleteQuestion($id)
    {
        $question = FitToWorkQuestion::findOrFail($id);
        $question->delete();

        return redirect()->route('fittowork.master.questions')->with('success', 'Pertanyaan berhasil dihapus.');
    }

    /* -------------------------------------------------------------
     * 2. MASTER NEXT ACTIONS
     * -----------------------------------------------------------*/
    public function nextActions()
    {
        $actions = FitToWorkNextAction::orderBy('sort_order')->get();
        return view('fittowork.master.next_actions', compact('actions'));
    }

    public function storeNextAction(Request $request)
    {
        $validated = $request->validate([
            'action_code' => 'required|string|max:50|unique:fit_to_work_next_actions,action_code',
            'action_name' => 'required|string|max:255',
            'action_type' => 'required|string',
            'severity_trigger' => 'required|string',
            'target_role' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'nullable|integer',
            'sort_order' => 'required|integer',
        ]);

        FitToWorkNextAction::create([
            'action_code' => $validated['action_code'],
            'action_name' => $validated['action_name'],
            'action_type' => $validated['action_type'],
            'severity_trigger' => $validated['severity_trigger'],
            'target_role' => $validated['target_role'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('fittowork.master.next-actions')->with('success', 'Tindak Lanjut Fit to Work berhasil ditambahkan.');
    }

    public function updateNextAction(Request $request, $id)
    {
        $action = FitToWorkNextAction::findOrFail($id);

        $validated = $request->validate([
            'action_code' => "required|string|max:50|unique:fit_to_work_next_actions,action_code,{$id}",
            'action_name' => 'required|string|max:255',
            'action_type' => 'required|string',
            'severity_trigger' => 'required|string',
            'target_role' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'nullable|integer',
            'sort_order' => 'required|integer',
        ]);

        $action->update([
            'action_code' => $validated['action_code'],
            'action_name' => $validated['action_name'],
            'action_type' => $validated['action_type'],
            'severity_trigger' => $validated['severity_trigger'],
            'target_role' => $validated['target_role'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('fittowork.master.next-actions')->with('success', 'Tindak Lanjut Fit to Work berhasil diperbarui.');
    }

    public function toggleNextAction($id)
    {
        $action = FitToWorkNextAction::findOrFail($id);
        $action->is_active = !$action->is_active;
        $action->save();

        return redirect()->back()->with('success', "Status aksi {$action->action_code} berhasil diubah.");
    }

    public function deleteNextAction($id)
    {
        $action = FitToWorkNextAction::findOrFail($id);
        $action->delete();

        return redirect()->route('fittowork.master.next-actions')->with('success', 'Tindak Lanjut berhasil dihapus.');
    }

    /* -------------------------------------------------------------
     * 3. MASTER SUPERVISORS & MEDICS
     * -----------------------------------------------------------*/
    public function supervisors()
    {
        $supervisors = FitToWorkSupervisor::orderBy('name')->get();
        return view('fittowork.master.supervisors', compact('supervisors'));
    }

    public function storeSupervisor(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'site_code' => 'required|string|max:50',
            'company_code' => 'required|string|max:50',
        ]);

        FitToWorkSupervisor::create([
            'nik' => $validated['nik'] ?? null,
            'name' => $validated['name'],
            'position' => $validated['position'],
            'department' => $validated['department'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'site_code' => $validated['site_code'],
            'company_code' => $validated['company_code'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('fittowork.master.supervisors')->with('success', 'Data Supervisor / Pengawas berhasil ditambahkan.');
    }

    public function updateSupervisor(Request $request, $id)
    {
        $supervisor = FitToWorkSupervisor::findOrFail($id);

        $validated = $request->validate([
            'nik' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'site_code' => 'required|string|max:50',
            'company_code' => 'required|string|max:50',
        ]);

        $supervisor->update([
            'nik' => $validated['nik'] ?? null,
            'name' => $validated['name'],
            'position' => $validated['position'],
            'department' => $validated['department'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'site_code' => $validated['site_code'],
            'company_code' => $validated['company_code'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('fittowork.master.supervisors')->with('success', 'Data Supervisor berhasil diperbarui.');
    }

    public function toggleSupervisor($id)
    {
        $supervisor = FitToWorkSupervisor::findOrFail($id);
        $supervisor->is_active = !$supervisor->is_active;
        $supervisor->save();

        return redirect()->back()->with('success', "Status pengawas {$supervisor->name} berhasil diubah.");
    }

    public function deleteSupervisor($id)
    {
        $supervisor = FitToWorkSupervisor::findOrFail($id);
        $supervisor->delete();

        return redirect()->route('fittowork.master.supervisors')->with('success', 'Data Supervisor berhasil dihapus.');
    }

    /* -------------------------------------------------------------
     * 4. MASTER CRITERIA & THRESHOLDS
     * -----------------------------------------------------------*/
    public function criteria()
    {
        $criteria = FitToWorkCriteria::orderBy('category')->get();
        return view('fittowork.master.criteria', compact('criteria'));
    }

    public function storeCriteria(Request $request)
    {
        $validated = $request->validate([
            'criteria_code' => 'required|string|max:50|unique:fit_to_work_criteria,criteria_code',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'normal_min' => 'nullable|numeric',
            'normal_max' => 'nullable|numeric',
            'warning_min' => 'nullable|numeric',
            'warning_max' => 'nullable|numeric',
            'unfit_threshold' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:50',
            'action_guideline' => 'nullable|string',
        ]);

        FitToWorkCriteria::create([
            'criteria_code' => $validated['criteria_code'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'normal_min' => $validated['normal_min'] ?? null,
            'normal_max' => $validated['normal_max'] ?? null,
            'warning_min' => $validated['warning_min'] ?? null,
            'warning_max' => $validated['warning_max'] ?? null,
            'unfit_threshold' => $validated['unfit_threshold'] ?? null,
            'unit' => $validated['unit'] ?? null,
            'action_guideline' => $validated['action_guideline'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('fittowork.master.criteria')->with('success', 'Parameter Kebugaran berhasil ditambahkan.');
    }

    public function updateCriteria(Request $request, $id)
    {
        $crit = FitToWorkCriteria::findOrFail($id);

        $validated = $request->validate([
            'criteria_code' => "required|string|max:50|unique:fit_to_work_criteria,criteria_code,{$id}",
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'normal_min' => 'nullable|numeric',
            'normal_max' => 'nullable|numeric',
            'warning_min' => 'nullable|numeric',
            'warning_max' => 'nullable|numeric',
            'unfit_threshold' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:50',
            'action_guideline' => 'nullable|string',
        ]);

        $crit->update([
            'criteria_code' => $validated['criteria_code'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'normal_min' => $validated['normal_min'] ?? null,
            'normal_max' => $validated['normal_max'] ?? null,
            'warning_min' => $validated['warning_min'] ?? null,
            'warning_max' => $validated['warning_max'] ?? null,
            'unfit_threshold' => $validated['unfit_threshold'] ?? null,
            'unit' => $validated['unit'] ?? null,
            'action_guideline' => $validated['action_guideline'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('fittowork.master.criteria')->with('success', 'Parameter Kebugaran berhasil diperbarui.');
    }

    public function toggleCriteria($id)
    {
        $crit = FitToWorkCriteria::findOrFail($id);
        $crit->is_active = !$crit->is_active;
        $crit->save();

        return redirect()->back()->with('success', "Status parameter {$crit->name} berhasil diubah.");
    }

    public function deleteCriteria($id)
    {
        $crit = FitToWorkCriteria::findOrFail($id);
        $crit->delete();

        return redirect()->route('fittowork.master.criteria')->with('success', 'Parameter Kebugaran berhasil dihapus.');
    }
}
