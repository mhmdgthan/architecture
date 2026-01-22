@extends('admin.layout')

@section('title', 'Projects')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Manage Projects</h2>
    <a href="{{ route('admin.projects.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus mr-2"></i>Add Project
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
        @forelse($projects as $project)
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
            <div class="aspect-video bg-gray-200 overflow-hidden">
                @if($project->images && is_array($project->images) && count($project->images) > 0)
                    @if(str_starts_with($project->images[0], 'uploads/'))
                        <img src="{{ asset($project->images[0]) }}" alt="{{ $project->title }}" 
                             class="w-full h-full object-cover">
                    @else
                        <img src="{{ Vite::asset($project->images[0]) }}" alt="{{ $project->title }}" 
                             class="w-full h-full object-cover">
                    @endif
                @else
                    <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-image text-gray-500 text-3xl"></i>
                    </div>
                @endif
            </div>
            
            <div class="p-4">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="font-semibold text-gray-900 text-lg">{{ $project->title }}</h3>
                    <div class="flex space-x-1">
                        @if($project->is_featured)
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">
                                <i class="fas fa-star"></i>
                            </span>
                        @endif
                        <span class="px-2 py-1 text-xs rounded-full {{ $project->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $project->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
                
                <p class="text-sm text-gray-600 mb-2">{{ $project->category }}</p>
                <p class="text-sm text-gray-500 mb-4">{{ Str::limit($project->short_description, 80) }}</p>
                
                <div class="flex justify-between items-center">
                    <div class="text-xs text-gray-400">
                        @if($project->location)
                            <i class="fas fa-map-marker-alt mr-1"></i>{{ $project->location }}
                        @endif
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.projects.edit', $project) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="text-red-600 hover:text-red-800 text-sm" 
                                onclick="deleteProject({{ $project->id }})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-folder-open text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No projects found</h3>
            <p class="text-gray-500 mb-4">Get started by creating your first project</p>
            <a href="{{ route('admin.projects.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i>Add Project
            </a>
        </div>
        @endforelse
    </div>
</div>

<div class="mt-6">
    {{ $projects->links() }}
</div>

<script>
function deleteProject(projectId) {
    console.log('Delete project clicked:', projectId);
    console.log('window.deleteItem exists:', typeof window.deleteItem);
    
    if (typeof window.deleteItem === 'function') {
        window.deleteItem(
            'Delete Project',
            'Are you sure you want to delete this project? This action cannot be undone.',
            function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/projects/${projectId}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        );
    } else {
        // Fallback
        if (confirm('Are you sure you want to delete this project?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/projects/${projectId}`;
            form.innerHTML = `
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
}
</script>
@endsection