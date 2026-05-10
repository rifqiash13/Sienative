<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Talent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::orderBy('sort_order')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $projects = $query->paginate(10)->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string|max:100',
            'revenue' => 'nullable|numeric|min:0',
            'deadline_date' => 'nullable|date',
        ]);

        $validated['uuid'] = (string) Str::uuid();

        Project::create($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $project->load(['talents', 'milestones']);
        // Form lists
        $availableTalents = Talent::orderBy('name')->get();
        
        return view('admin.projects.show', compact('project', 'availableTalents'));
    }

    public function clientPortal($uuid)
    {
        $project = Project::with('milestones')->where('uuid', $uuid)->firstOrFail();
        return view('admin.projects.client_portal', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string|max:100',
            'revenue' => 'nullable|numeric|min:0',
            'deadline_date' => 'nullable|date',
        ]);

        $project->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        if ($project->image_path && File::exists(public_path($project->image_path))) {
            File::delete(public_path($project->image_path));
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    public function toggleActive(Project $project)
    {
        $project->update(['is_active' => !$project->is_active]);
        return redirect()->back()->with('success', 'Status proyek diperbarui.');
    }

    public function publishToPortfolio(Project $project)
    {
        \App\Models\Portfolio::create([
            'title' => $project->title,
            'client_name' => $project->client_name,
            'category' => $project->category,
            'description' => $project->description,
            'image_path' => $project->image_path,
            'project_url' => $project->project_url,
            'sort_order' => \App\Models\Portfolio::max('sort_order') + 1,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Proyek berhasil dipublikasikan ke Portofolio. Anda dapat melengkapi gambarnya di menu Portofolio.');
    }
}
