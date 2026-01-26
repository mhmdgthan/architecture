<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutHero;
use Illuminate\Http\Request;

class AboutHeroController extends Controller
{
    public function index()
    {
        // Get all slides from database
        $slides = $this->getAllSlides();
        return view('admin.about-hero.index', compact('slides'));
    }
    
    private function getAllSlides()
    {
        $slides = [];
        $i = 1;
        
        // Get existing slides - cek sampai 20 slide untuk memastikan tidak ada yang terlewat
        while ($i <= 20) {
            $image = AboutHero::get("hero_image_$i");
            $title = AboutHero::get("slide_title_$i");
            $description = AboutHero::get("slide_description_$i");
            
            // Jika ada data (image, title, atau description), tambahkan slide
            if ($image || $title || $description) {
                $slides[] = [
                    'id' => $i,
                    'image' => $image,
                    'title' => $title ?: '',
                    'description' => $description ?: ''
                ];
            }
            $i++;
        }
        
        return $slides;
    }
    
    public function addSlide(Request $request)
    {
        // Cari ID slide berikutnya yang tersedia
        $nextId = 1;
        while (AboutHero::get("slide_title_$nextId") !== null || 
               AboutHero::get("slide_description_$nextId") !== null || 
               AboutHero::get("hero_image_$nextId") !== null) {
            $nextId++;
        }
        
        // Add empty slide dengan placeholder
        AboutHero::set("slide_title_$nextId", 'New Slide Title');
        AboutHero::set("slide_description_$nextId", 'New slide description');
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Hero created successfully!']);
        }
        
        return redirect()->route('admin.about-hero.index')->with('success', 'Hero created successfully!');
    }
    
    public function deleteSlide(Request $request, $slideId)
    {
        // Delete image file if exists
        $image = AboutHero::get("hero_image_$slideId");
        if ($image && str_starts_with($image, 'uploads/')) {
            $imagePath = public_path($image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        // Simply remove the slide data (no reordering)
        AboutHero::forget("hero_image_$slideId");
        AboutHero::forget("slide_title_$slideId");
        AboutHero::forget("slide_description_$slideId");
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Hero deleted successfully!']);
        }
        
        return redirect()->route('admin.about-hero.index')->with('success', 'Hero deleted successfully!');
    }


  public function update(Request $request)
{
    $request->validate([
        'about_title' => 'nullable|string|max:255',
        'about_description' => 'nullable|string',
    ]);

    // Update about settings
    if ($request->filled('about_title')) {
        AboutHero::set('about_title', $request->about_title);
    }
    if ($request->filled('about_description')) {
        AboutHero::set('about_description', $request->about_description);
    }

    // Handle dynamic slides
    $slideData = $request->input('slides', []);
    foreach ($slideData as $slideId => $data) {
        // Update slide titles and descriptions
        if (isset($data['title'])) {
            AboutHero::set("slide_title_$slideId", $data['title']);
        }
        if (isset($data['description'])) {
            AboutHero::set("slide_description_$slideId", $data['description']);
        }
        
        // Handle image upload
        if ($request->hasFile("slides.$slideId.image")) {
            // Delete old image if exists
            $oldImage = AboutHero::get("hero_image_$slideId");
            if ($oldImage && str_starts_with($oldImage, 'uploads/')) {
                $oldImagePath = public_path($oldImage);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            
            $file = $request->file("slides.$slideId.image");
            $filename = "hero_$slideId" . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            
            AboutHero::set("hero_image_$slideId", 'uploads/' . $filename);
        }
    }

    return redirect()->route('admin.about-hero.index')->with('success', 'Hero updated successfully!');
}
}