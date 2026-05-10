<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectMilestone;
use Illuminate\Http\Request;

class ProjectMilestoneController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $project->milestones()->create([
            'title' => $validated['title'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'todo',
            'order' => $project->milestones()->count() + 1
        ]);

        return back()->with('success', 'Milestone berhasil ditambahkan.');
    }

    public function update(Request $request, ProjectMilestone $milestone)
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,review,done',
            'note'   => 'nullable|string',
        ]);

        $milestone->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $milestone->status]);
        }

        return back()->with('success', 'Status milestone diperbarui.');
    }

    public function destroy(ProjectMilestone $milestone)
    {
        $milestone->delete();
        return back()->with('success', 'Milestone dihapus.');
    }
}
