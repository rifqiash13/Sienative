<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Service;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_messages' => ContactMessage::count(),
            'unread_messages' => ContactMessage::unread()->count(),
            'total_clients' => Client::count(),
            'total_projects' => Project::count(),
            'total_talents' => \App\Models\Talent::count(),
            'total_revenue' => Project::sum('revenue')
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentProjects = Project::latest()->take(5)->get();
        $topTalents = \App\Models\Talent::withCount('assignments')->orderByDesc('assignments_count')->take(4)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentProjects', 'topTalents'));
    }
}
