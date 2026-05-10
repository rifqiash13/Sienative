<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrmActivity;
use App\Models\CrmLead;
use Illuminate\Http\Request;

class CrmActivityController extends Controller
{
    public function store(Request $request, CrmLead $lead)
    {
        $validated = $request->validate([
            'type' => 'required|in:note,email,call,meeting,task',
            'description' => 'required|string',
            'activity_date' => 'nullable|date',
            'is_reminder' => 'boolean',
            'reminder_date' => 'nullable|date|required_if:is_reminder,1',
        ]);

        $lead->activities()->create($validated);

        return redirect()->back()->with('success', 'Aktivitas berhasil dicatat.');
    }

    public function complete(CrmActivity $activity)
    {
        $activity->update(['is_completed' => true]);
        
        return redirect()->back()->with('success', 'Task/Reminder telah ditandai selesai.');
    }
}
