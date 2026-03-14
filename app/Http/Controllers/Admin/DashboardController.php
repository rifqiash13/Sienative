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
            'total_testimonials' => Testimonial::count(),
            'total_clients' => Client::count(),
            'total_services' => Service::count(),
            'total_products' => Product::count(),
            'total_projects' => Project::count(),
            'total_employees' => Employee::count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages'));
    }
}
