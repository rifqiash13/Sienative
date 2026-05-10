<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrmLead;
use App\Models\CrmContact;
use App\Models\Project;
use Illuminate\Http\Request;

class CrmLeadController extends Controller
{
    public function index()
    {
        $leads = CrmLead::with(['contact', 'tasks'])->latest()->paginate(10);
        return view('admin.crm.leads.index', compact('leads'));
    }

    public function create()
    {
        $contacts = CrmContact::orderBy('first_name')->get();
        return view('admin.crm.leads.create', compact('contacts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'crm_contact_id' => 'nullable|exists:crm_contacts,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'value' => 'nullable|numeric|min:0',
            'expected_close_date' => 'nullable|date',
        ]);

        $validated['status'] = 'new';
        $validated['stage'] = 'prospect';

        $lead = CrmLead::create($validated);

        // Create initial Kanban tasks (9 Steps Pre-Sales)
        $defaultTasks = [
            '1. Prospecting / Mencari Calon Client',
            '2. Initial Approach / Perkenalan',
            '3. Qualification / Menilai Kelayakan',
            '4. Discovery Meeting / Penggalian Kebutuhan',
            '5. Solution Mapping / Menyusun Solusi',
            '6. Estimasi Biaya & Timeline',
            '7. Proposal / Penawaran Resmi',
            '8. Presentasi Proposal & Negosiasi',
            '9. Closing / Deal Project'
        ];

        foreach ($defaultTasks as $index => $taskTitle) {
            \App\Models\CrmLeadTask::create([
                'crm_lead_id' => $lead->id,
                'title' => $taskTitle,
                'status' => 'todo',
                'order_no' => $index + 1
            ]);
        }

        return redirect()->route('admin.crm.leads.index')->with('success', 'Peluang baru berhasil ditambahkan beserta Kanban Board.');
    }

    public function toggleTask(Request $request, CrmLead $lead)
    {
        $taskId = $request->input('task_id');
        $tasks = $lead->pipeline_tasks ?? [];

        foreach ($tasks as &$task) {
            if ($task['id'] === $taskId) {
                // Toggle completion
                $task['is_completed'] = !$task['is_completed'];
                break;
            }
        }

        $lead->update(['pipeline_tasks' => $tasks]);

        // Auto update stage based on progress
        $completedCount = collect($tasks)->where('is_completed', true)->count();
        if ($completedCount == 1) { $lead->update(['stage' => 'qualification']); }
        elseif ($completedCount == 2) { $lead->update(['stage' => 'qualification']); }
        elseif ($completedCount == 3) { $lead->update(['stage' => 'proposal']); }
        elseif ($completedCount == 4) { $lead->update(['stage' => 'negotiation']); }
        elseif ($completedCount == 5 && $lead->stage !== 'closed_won') { 
            $lead->update(['stage' => 'closed_won']);
            
            // Trigger Project Creation
            $clientName = $lead->contact ? ($lead->contact->company->name ?? ($lead->contact->first_name . ' ' . $lead->contact->last_name)) : null;
            $newProject = Project::create([
                'title' => $lead->title,
                'client_name' => $clientName,
                'description' => $lead->description ?? 'Project otomatis degenerate dari CRM Pipeline.',
                'is_active' => true,
            ]);
            
            $lead->update(['project_id' => $newProject->id]);
            
            return redirect()->back()->with('success', 'Selamat! Deal berhasil ditutup dan proyek internal telah dibuat otomatis.');
        }

        return redirect()->back()->with('success', 'Status checklist diperbarui.');
    }

    public function show(CrmLead $lead)
    {
        $lead->load(['contact.company', 'activities', 'tasks']);
        return view('admin.crm.leads.show', compact('lead'));
    }

    public function proposal(CrmLead $lead)
    {
        $lead->load('contact.company');
        return view('admin.crm.leads.proposal', compact('lead'));
    }

    public function edit(CrmLead $lead)
    {
        $contacts = CrmContact::orderBy('first_name')->get();
        return view('admin.crm.leads.edit', compact('lead', 'contacts'));
    }

    public function update(Request $request, CrmLead $lead)
    {
        $validated = $request->validate([
            'crm_contact_id' => 'nullable|exists:crm_contacts,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'value' => 'nullable|numeric|min:0',
            'expected_close_date' => 'nullable|date',
        ]);

        $previousStage = $lead->stage;
        $lead->update($validated);

        if ($previousStage !== 'closed_won' && $lead->stage === 'closed_won') {
            $clientName = $lead->contact ? ($lead->contact->company->name ?? ($lead->contact->first_name . ' ' . $lead->contact->last_name)) : null;
            
            $newProject = Project::create([
                'title' => $lead->title,
                'client_name' => $clientName,
                'description' => $lead->description ?? 'Project otomatis degenerate dari CRM Pipeline.',
                'is_active' => true,
            ]);
            
            $lead->update(['project_id' => $newProject->id]);

            return redirect()->route('admin.crm.leads.index')->with('success', 'Peluang berhasil diperbarui & otomatis masuk ke Proyek internal!');
        }

        return redirect()->route('admin.crm.leads.index')->with('success', 'Peluang berhasil diperbarui.');
    }

    public function destroy(CrmLead $lead)
    {
        $lead->delete();
        return redirect()->route('admin.crm.leads.index')->with('success', 'Peluang berhasil dihapus.');
    }
}
