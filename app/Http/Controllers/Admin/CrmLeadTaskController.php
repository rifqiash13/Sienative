<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrmLeadTask;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CrmLeadTaskController extends Controller
{
    public function updateStatus(Request $request, CrmLeadTask $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done'
        ]);

        $task->update($validated);
        $lead = $task->lead;

        if ($task->status === 'done' && str_contains(strtolower($task->title), 'deal') && $lead->stage !== 'closed_won') {
            $lead->update(['stage' => 'closed_won']);
            
            // Trigger Project Creation
            $clientName = $lead->contact ? ($lead->contact->company->name ?? ($lead->contact->first_name . ' ' . $lead->contact->last_name)) : null;
            $newProject = Project::create([
                'title' => $lead->title,
                'client_name' => $clientName,
                'description' => $lead->description ?? 'Project otomatis degenerate dari CRM Pipeline Kanban.',
                'is_active' => true,
            ]);
            
            $lead->update(['project_id' => $newProject->id]);

            // Auto-create 7 Project Milestones (Execution Phase)
            $milestones = [
                '10. Kickoff Project',
                '11. Analisis Detail & Requirement Final',
                '12. Design Phase',
                '13. Development Phase',
                '14. Testing & UAT',
                '15. Deployment / Go Live',
                '16. After Go-Live / Maintenance & Support'
            ];

            foreach ($milestones as $index => $mTitle) {
                \App\Models\ProjectMilestone::create([
                    'project_id' => $newProject->id,
                    'title' => $mTitle,
                    'status' => 'pending',
                    'order' => $index + 1
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Selamat! Deal berhasil dan proyek eksekusi (7 Milestone) otomatis dibuat.',
                'task' => $task,
                'is_deal' => true
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status tahapan berhasil diperbarui.',
            'task' => $task,
            'is_deal' => false
        ]);
    }

    public function updateDetails(Request $request, CrmLeadTask $task)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string',
            'meeting_link' => 'nullable|string',
            'document' => 'nullable|file|max:10240' // max 10MB
        ]);

        if ($request->hasFile('document')) {
            // Delete old file if exists
            if ($task->document_path && Storage::disk('public')->exists($task->document_path)) {
                Storage::disk('public')->delete($task->document_path);
            }
            $path = $request->file('document')->store('crm_tasks', 'public');
            $task->document_path = $path;
        }

        $task->notes = $validated['notes'] ?? $task->notes;
        $task->meeting_link = $validated['meeting_link'] ?? $task->meeting_link;
        $task->save();

        return back()->with('success', 'Detail aktivitas SOP berhasil disimpan.');
    }
}
