@extends('admin.layout')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-xl font-semibold">Edit Project</h2>
    </div>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                <select name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Category</option>
                    <option value="Residential" {{ old('category', $project->category) == 'Residential' ? 'selected' : '' }}>Residential</option>
                    <option value="Commercial" {{ old('category', $project->category) == 'Commercial' ? 'selected' : '' }}>Commercial</option>
                    <option value="Interior" {{ old('category', $project->category) == 'Interior' ? 'selected' : '' }}>Interior</option>
                    <option value="Urbanism" {{ old('category', $project->category) == 'Urbanism' ? 'selected' : '' }}>Urbanism</option>
                    <option value="Modern House" {{ old('category', $project->category) == 'Modern House' ? 'selected' : '' }}>Modern House</option>
                </select>
                @error('category')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
            <textarea name="short_description" rows="2" 
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('short_description', $project->short_description) }}</textarea>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
            <textarea name="description" rows="4" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $project->description) }}</textarea>
            @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                <input type="text" name="location" value="{{ old('location', $project->location) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Client</label>
                <input type="text" name="client" value="{{ old('client', $project->client) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <input type="number" name="year" value="{{ old('year', $project->year) }}" min="2000" max="2030"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Project Images</label>
            <input type="file" name="images[]" multiple accept="image/*" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-sm text-gray-500 mt-1">Select multiple images (optional - leave empty to keep existing images)</p>
            
            @if($project->images && count($project->images) > 0)
                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-700 mb-2">Current Images:</p>
                    <div class="grid grid-cols-3 gap-4">
                        @foreach($project->images as $image)
                            <div class="relative">
                                @if(str_starts_with($image, 'uploads/'))
                                    <img src="{{ asset($image) }}" alt="Project Image" class="w-full h-24 object-cover rounded">
                                @else
                                    <img src="{{ Vite::asset($image) }}" alt="Project Image" class="w-full h-24 object-cover rounded">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
            <input type="file" name="featured_image" accept="image/*" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-sm text-gray-500 mt-1">Select featured image (optional - leave empty to keep existing)</p>
            
            @if($project->featured_image)
                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-700 mb-2">Current Featured Image:</p>
                    @if(str_starts_with($project->featured_image, 'uploads/'))
                        <img src="{{ asset($project->featured_image) }}" alt="Featured Image" class="w-32 h-24 object-cover rounded">
                    @else
                        <img src="{{ Vite::asset($project->featured_image) }}" alt="Featured Image" class="w-32 h-24 object-cover rounded">
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center space-x-6 mt-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                <span class="ml-2 text-sm text-gray-700">Featured Project</span>
            </label>

            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $project->is_active) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                <span class="ml-2 text-sm text-gray-700">Active</span>
            </label>
        </div>

        <div class="flex justify-end space-x-4 mt-8">
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update Project</button>
        </div>
    </form>
</div>


@endsection