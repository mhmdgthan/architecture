@extends('admin.layout')

@section('title', 'Services')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Manage Services</h2>
    <a href="{{ route('admin.services.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus mr-2"></i>Add Service
    </a>
</div>

<!-- Service Settings Section -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-lg font-semibold mb-4">Service Section Settings</h3>
    <form method="POST" action="{{ route('admin.services.update-settings') }}">
        @csrf
        @php
            $firstService = App\Models\Service::first();
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Section Title</label>
                <input type="text" name="section_title" value="{{ $firstService->section_title ?? 'What We Do' }}" 
                       placeholder="e.g., What We Do"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Section Subtitle</label>
                <input type="text" name="section_subtitle" value="{{ $firstService->section_subtitle ?? 'Our Full-Service Approach' }}" 
                       placeholder="e.g., Our Full-Service Approach"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Button Text</label>
                <input type="text" name="button_text" value="{{ $firstService->button_text ?? 'VIEW FULL SERVICE LIST' }}" 
                       placeholder="e.g., VIEW FULL SERVICE LIST"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                <i class="fas fa-save mr-2"></i>Update Settings
            </button>
        </div>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($services as $service)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $service->title }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-500">{{ Str::limit($service->description, 100) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $service->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="text-red-600 hover:text-red-900" onclick="deleteService({{ $service->id }})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                        No services found. <a href="{{ route('admin.services.create') }}" class="text-blue-600">Create one</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $services->links() }}
</div>

<script>
function deleteService(serviceId) {
    console.log('Delete service clicked:', serviceId);
    console.log('window.deleteItem exists:', typeof window.deleteItem);
    
    if (typeof window.deleteItem === 'function') {
        window.deleteItem(
            'Delete Service',
            'Are you sure you want to delete this service? This action cannot be undone.',
            function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/services/${serviceId}`;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        );
    } else {
        // Fallback
        if (confirm('Are you sure you want to delete this service?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/services/${serviceId}`;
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