<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectTalent;
use Illuminate\Http\Request;

class ProjectTalentController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'talent_id'    => 'required|exists:talents,id',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'fee'          => 'nullable|numeric|min:0',
            'deliverables' => 'required|string',
        ]);

        $project->talents()->attach($validated['talent_id'], [
            'start_date'   => $validated['start_date'] ?? null,
            'end_date'     => $validated['end_date'] ?? null,
            'fee'          => $validated['fee'] ?? 0,
            'deliverables' => $validated['deliverables'] ?? '',
            'status'       => 'assigned'
        ]);

        return back()->with('success', 'Talent berhasil ditugaskan ke proyek.');
    }

    public function uploadContract(Request $request, Project $project, ProjectTalent $assignment)
    {
        $request->validate([
            'contract_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        if ($assignment->project_id !== $project->id) { abort(404); }

        // Delete old file if exists
        if ($assignment->contract_pdf_path && \Storage::disk('public')->exists($assignment->contract_pdf_path)) {
            \Storage::disk('public')->delete($assignment->contract_pdf_path);
        }

        $path = $request->file('contract_pdf')->store("contracts/project-{$project->id}", 'public');
        $assignment->update(['contract_pdf_path' => $path]);

        return back()->with('success', 'Kontrak PDF berhasil diunggah.');
    }

    public function destroy(Project $project, ProjectTalent $assignment)
    {
        if ($assignment->project_id !== $project->id) { abort(404); }

        if ($assignment->contract_pdf_path && \Storage::disk('public')->exists($assignment->contract_pdf_path)) {
            \Storage::disk('public')->delete($assignment->contract_pdf_path);
        }

        $assignment->delete();
        return back()->with('success', 'Talent dihapus dari tugas proyek ini.');
    }
}
