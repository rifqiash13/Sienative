<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Talent;
use App\Models\Project;
use Illuminate\Http\Request;

class TalentController extends Controller
{
    public function index()
    {
        $talents = Talent::withCount('assignments')
            ->with(['assignments' => function ($q) {
                $q->where('status', '!=', 'completed')->with('project');
            }])
            ->latest()
            ->paginate(20);
        return view('admin.talents.index', compact('talents'));
    }

    public function show(Talent $talent)
    {
        $talent->load([
            'assignments.project',
        ]);
        $totalEarned = $talent->assignments->sum('fee');
        $activeAssignments = $talent->assignments->filter(fn($a) => $a->project && $a->status !== 'completed');
        $completedAssignments = $talent->assignments->filter(fn($a) => $a->status === 'completed');

        return view('admin.talents.show', compact('talent', 'totalEarned', 'activeAssignments', 'completedAssignments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'role'          => 'required|string|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'phone'         => 'nullable|string|max:255',
            'rate'          => 'nullable|numeric|min:0',
            'notes'         => 'nullable|string',
        ]);

        Talent::create($validated);
        return back()->with('success', 'Freelancer berhasil ditambahkan ke Talent Pool.');
    }

    public function update(Request $request, Talent $talent)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'role'         => 'required|string|max:255',
            'portfolio_url'=> 'nullable|url|max:255',
            'phone'        => 'nullable|string|max:255',
            'rate'         => 'nullable|numeric|min:0',
            'notes'        => 'nullable|string',
            'is_available' => 'boolean',
        ]);

        $talent->update($validated);
        return back()->with('success', 'Data talent berhasil diperbarui.');
    }

    public function destroy(Talent $talent)
    {
        $talent->delete();
        return back()->with('success', 'Talent berhasil dihapus dari database.');
    }
}
