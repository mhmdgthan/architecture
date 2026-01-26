<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Message;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function api(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query) || strlen($query) < 2) {
            return response()->json([
                'projects' => [],
                'services' => [],
                'contacts' => []
            ]);
        }
        
        // Search projects
        $projects = Project::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->orWhere('category', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get(['id', 'title', 'category']);
        
        // Search services
        $services = Service::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get(['id', 'title']);
        
        // Search messages (not contacts)
        $contacts = Message::where('name', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%")
            ->orWhere('message', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get(['id', 'name', 'email']);
        
        return response()->json([
            'projects' => $projects,
            'services' => $services,
            'contacts' => $contacts
        ]);
    }
}