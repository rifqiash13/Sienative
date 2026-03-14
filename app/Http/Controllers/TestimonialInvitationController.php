<?php

namespace App\Http\Controllers;

use App\Models\TestimonialInvitation;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialInvitationController extends Controller
{
    public function show(string $token)
    {
        $invitation = TestimonialInvitation::where('token', $token)->firstOrFail();

        if ($invitation->status === 'completed') {
            return view('testimonials.already-submitted', compact('invitation'));
        }

        if ($invitation->isExpired()) {
            return view('testimonials.expired', compact('invitation'));
        }

        return view('testimonials.submit', compact('invitation'));
    }

    public function store(Request $request, string $token)
    {
        $invitation = TestimonialInvitation::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        if ($invitation->isExpired()) {
            return view('testimonials.expired', compact('invitation'));
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'content' => 'required|string|min:20',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $testimonial = Testimonial::create([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'company' => $validated['company'] ?? $invitation->company_name,
            'content' => $validated['content'],
            'rating' => $validated['rating'],
            'is_active' => false,
            'sort_order' => 0,
        ]);

        $invitation->update([
            'status' => 'completed',
            'completed_at' => now(),
            'testimonial_id' => $testimonial->id,
        ]);

        return redirect()->route('testimonial.thankyou', $token);
    }

    public function thankyou(string $token)
    {
        $invitation = TestimonialInvitation::where('token', $token)->firstOrFail();
        return view('testimonials.thankyou', compact('invitation'));
    }
}
