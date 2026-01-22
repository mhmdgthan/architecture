<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'projects' => Project::count(),
            'services' => Service::count(),
            'contacts' => Contact::count(),
            'unread_contacts' => Contact::where('is_read', false)->count(),
        ];

        $recent_projects = Project::latest()->take(4)->get();
        $recent_contacts = Contact::latest()->take(3)->get();

        return view('admin.dashboard', compact('stats', 'recent_projects', 'recent_contacts'));
    }
}
