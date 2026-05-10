<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrmLead;
use App\Models\CrmActivity;

class CrmDashboardController extends Controller
{
    public function index()
    {
        // Totals
        $totalLeads = CrmLead::whereNotIn('status', ['unqualified'])->count();
        $totalPipelineValue = CrmLead::whereNotIn('stage', ['closed_lost', 'closed_won'])->sum('value');
        $wonValue = CrmLead::where('stage', 'closed_won')->sum('value');

        // Funnel
        $funnel = [
            'prospect' => CrmLead::where('stage', 'prospect')->count(),
            'qualification' => CrmLead::where('stage', 'qualification')->count(),
            'proposal' => CrmLead::where('stage', 'proposal')->count(),
            'negotiation' => CrmLead::where('stage', 'negotiation')->count(),
            'closed_won' => CrmLead::where('stage', 'closed_won')->count(),
        ];

        // Active Reminders
        $activeReminders = CrmActivity::with('lead.contact.company')
                            ->where('is_reminder', true)
                            ->where('is_completed', false)
                            ->orderBy('reminder_date', 'asc')
                            ->take(10)
                            ->get();

        return view('admin.crm.dashboard', compact('totalLeads', 'totalPipelineValue', 'wonValue', 'funnel', 'activeReminders'));
    }
}
