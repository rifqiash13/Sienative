<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FreelancerCandidate;
use App\Models\Talent;
use Illuminate\Http\Request;

class FreelancerCandidateController extends Controller
{
    public function index(Request $request)
    {
        $query = FreelancerCandidate::latest();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('role', 'like', "%{$q}%")
                    ->orWhere('skills', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $candidates = $query->paginate(15)->withQueryString();
        $sourcesOptions = ['LinkedIn', 'Referral', 'Komunitas', 'Marketplace Freelancer', 'Website/Portfolio', 'Lainnya'];

        return view('admin.freelancer_candidates.index', compact('candidates', 'sourcesOptions'));
    }

    public function show(FreelancerCandidate $freelancerCandidate)
    {
        // Compute AI score for the single candidate
        $score = 0;
        if ($freelancerCandidate->portfolio_url) $score += 20;
        if ($freelancerCandidate->phone)         $score += 15;
        if ($freelancerCandidate->email)         $score += 10;
        if ($freelancerCandidate->skills)        $score += 20;
        if (in_array($freelancerCandidate->source, ['LinkedIn', 'Referral'])) $score += 20;
        elseif ($freelancerCandidate->source) $score += 5;
        if ($freelancerCandidate->rate_max) {
            if ($freelancerCandidate->rate_max <= 5000000) $score += 25;
            elseif ($freelancerCandidate->rate_max <= 10000000) $score += 15;
            else $score += 5;
        }
        if ($freelancerCandidate->status === 'candidate') $score += 10;
        $score = min($score, 100);

        // Scoring breakdown
        $scoreBreakdown = [
            ['label' => 'Portofolio/LinkedIn URL', 'max' => 20, 'earned' => $freelancerCandidate->portfolio_url ? 20 : 0],
            ['label' => 'Nomor WhatsApp tersedia', 'max' => 15, 'earned' => $freelancerCandidate->phone ? 15 : 0],
            ['label' => 'Email tersedia', 'max' => 10, 'earned' => $freelancerCandidate->email ? 10 : 0],
            ['label' => 'Skills terisi lengkap', 'max' => 20, 'earned' => $freelancerCandidate->skills ? 20 : 0],
            ['label' => 'Sumber premium (LinkedIn/Referral)', 'max' => 20, 'earned' => in_array($freelancerCandidate->source, ['LinkedIn','Referral']) ? 20 : ($freelancerCandidate->source ? 5 : 0)],
            ['label' => 'Rate kompetitif (Max ≤ Rp 10jt)', 'max' => 25, 'earned' => $freelancerCandidate->rate_max ? ($freelancerCandidate->rate_max <= 5000000 ? 25 : ($freelancerCandidate->rate_max <= 10000000 ? 15 : 5)) : 0],
            ['label' => 'Status kandidat aktif', 'max' => 10, 'earned' => $freelancerCandidate->status === 'candidate' ? 10 : 0],
        ];

        $sourcesOptions = ['LinkedIn', 'Referral', 'Komunitas', 'Marketplace Freelancer', 'Website/Portfolio', 'Lainnya'];

        return view('admin.freelancer_candidates.show', compact('freelancerCandidate', 'score', 'scoreBreakdown', 'sourcesOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'role'          => 'required|string|max:255',
            'phone'         => 'nullable|string|max:50',
            'email'         => 'nullable|email|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'skills'        => 'nullable|string',
            'rate_min'      => 'nullable|numeric|min:0',
            'rate_max'      => 'nullable|numeric|min:0',
            'source'        => 'nullable|string|max:100',
            'notes'         => 'nullable|string',
        ]);

        FreelancerCandidate::create($validated);
        return back()->with('success', 'Kandidat freelancer berhasil ditambahkan ke database.');
    }

    public function update(Request $request, FreelancerCandidate $freelancerCandidate)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'role'          => 'required|string|max:255',
            'phone'         => 'nullable|string|max:50',
            'email'         => 'nullable|email|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'skills'        => 'nullable|string',
            'rate_min'      => 'nullable|numeric|min:0',
            'rate_max'      => 'nullable|numeric|min:0',
            'source'        => 'nullable|string|max:100',
            'notes'         => 'nullable|string',
            'status'        => 'required|in:candidate,hired,rejected',
        ]);

        $freelancerCandidate->update($validated);
        return back()->with('success', 'Data kandidat berhasil diperbarui.');
    }

    public function destroy(FreelancerCandidate $freelancerCandidate)
    {
        $freelancerCandidate->delete();
        return back()->with('success', 'Kandidat berhasil dihapus.');
    }

    public function promote(FreelancerCandidate $freelancerCandidate)
    {
        // Create new talent from candidate
        Talent::create([
            'name'          => $freelancerCandidate->name,
            'role'          => $freelancerCandidate->role,
            'phone'         => $freelancerCandidate->phone,
            'portfolio_url' => $freelancerCandidate->portfolio_url,
            'rate'          => $freelancerCandidate->rate_min ?? 0,
            'notes'         => $freelancerCandidate->notes,
            'is_available'  => true,
        ]);

        // Mark candidate as hired
        $freelancerCandidate->update(['status' => 'hired']);

        return back()->with('success', "🎉 {$freelancerCandidate->name} berhasil direkrut dan ditambahkan ke Talent Pool!");
    }
}
