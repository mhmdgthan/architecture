@extends('admin.layout')

@section('title', 'Search Results')
@section('subtitle', 'Results for "' . $query . '"')

@section('content')
<div class="space-y-6">
    @if($projects->count() > 0)
    <!-- Projects Results -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-folder text-blue-600 mr-2"></i>
            Projects ({{ $projects->count() }})
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($projects as $project)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                <h4 class="font-medium text-gray-900">{{ $project->title }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ $project->category }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ Str::limit($project->description, 80) }}</p>
                <div class="mt-3">
                    <a href="{{ route('admin.projects.edit', $project) }}" class="text-blue-600 hover:text-blue-700 text-sm">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($services->count() > 0)
    <!-- Services Results -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-briefcase text-green-600 mr-2"></i>
            Services ({{ $services->count() }})
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($services as $service)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                <h4 class="font-medium text-gray-900">{{ $service->title }}</h4>
                <p class="text-xs text-gray-500 mt-2">{{ Str::limit($service->description, 100) }}</p>
                <div class="mt-3">
                    <a href="{{ route('admin.services.edit', $service) }}" class="text-blue-600 hover:text-blue-700 text-sm">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($contacts->count() > 0)
    <!-- Messages Results -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-envelope text-yellow-600 mr-2"></i>
            Messages ({{ $contacts->count() }})
        </h3>
        <div class="space-y-3">
            @foreach($contacts as $contact)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-medium text-gray-900">{{ $contact->name }}</h4>
                        <p class="text-sm text-gray-600">{{ $contact->email }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ Str::limit($contact->message, 100) }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs {{ $contact->is_read ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ $contact->is_read ? 'Read' : 'Unread' }}
                        </span>
                        <p class="text-xs text-gray-400 mt-1">{{ $contact->created_at->diffForHumans() }}</p>
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="text-blue-600 hover:text-blue-700 text-sm mt-2 inline-block">
                            <i class="fas fa-eye mr-1"></i>View
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($projects->count() == 0 && $services->count() == 0 && $contacts->count() == 0)
    <!-- No Results -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
        <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No results found</h3>
        <p class="text-gray-500">Try searching with different keywords or check your spelling.</p>
        <a href="{{ route('admin.dashboard') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Back to Dashboard
        </a>
    </div>
    @endif
</div>
@endsection