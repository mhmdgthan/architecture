<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->paginate(10);
        return view('admin.services.index', compact('services'));
    }
    
    public function create()
    {
        return view('admin.services.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'section_title' => 'nullable|max:255',
            'section_subtitle' => 'nullable|max:255',
            'button_text' => 'nullable|max:255',
        ]);
        
        Service::create($request->all());
        return redirect()->route('admin.services.index')->with('success', 'Service created successfully!');
    }
    
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }
    
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'section_title' => 'nullable|max:255',
            'section_subtitle' => 'nullable|max:255',
            'button_text' => 'nullable|max:255',
        ]);
        
        $service->update($request->all());
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    }
    
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    }
    
    public function updateSettings(Request $request)
    {
        $request->validate([
            'section_title' => 'nullable|max:255',
            'section_subtitle' => 'nullable|max:255',
            'button_text' => 'nullable|max:255',
        ]);
        
        // Update first service record with settings
        $firstService = Service::first();
        if ($firstService) {
            $firstService->update([
                'section_title' => $request->section_title,
                'section_subtitle' => $request->section_subtitle,
                'button_text' => $request->button_text,
            ]);
        }
        
        return redirect()->route('admin.services.index')->with('success', 'Service settings updated successfully!');
    }
}
