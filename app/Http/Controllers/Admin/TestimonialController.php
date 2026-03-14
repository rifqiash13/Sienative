<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Project;
use App\Models\TestimonialInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::orderBy('sort_order')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $testimonials = $query->paginate(10)->withQueryString();

        $invitations = \App\Models\TestimonialInvitation::with('project')->latest()->get();

        return view('admin.testimonials.index', compact('testimonials', 'invitations'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }

    public function toggleActive(Testimonial $testimonial)
    {
        $testimonial->update(['is_active' => !$testimonial->is_active]);

        return back()->with('success', 'Status testimoni berhasil diubah.');
    }

    // --- Invitation Generation ---

    public function generateInvitation()
    {
        $projects = Project::active()->orderBy('created_at', 'desc')->get();
        return view('admin.testimonials.generate', compact('projects'));
    }

    public function storeInvitation(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
            'expires_in_days' => 'nullable|integer|min:1|max:90',
        ]);

        $project = null;
        if (!empty($validated['project_id'])) {
            $project = Project::find($validated['project_id']);
        }

        $invitation = TestimonialInvitation::create([
            'token' => Str::random(32),
            'client_name' => $validated['client_name'],
            'client_email' => $validated['client_email'],
            'company_name' => $validated['company_name'] ?? ($project ? $project->client_name : null),
            'project_id' => $project ? $project->id : null,
            'project_title' => $project ? $project->title : null,
            'expires_at' => $request->filled('expires_in_days') ? now()->addDays((int) $request->expires_in_days) : null,
        ]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Link testimoni berhasil dibuat!')
            ->with('generated_link', $invitation->getPublicUrl());
    }
}
