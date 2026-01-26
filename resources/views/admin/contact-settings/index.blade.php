@extends('admin.layout')

@section('title', 'Contact Settings')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-6">Contact Section Settings</h3>
    
    <form method="POST" action="{{ route('admin.contact-settings.update') }}">
        @csrf
        
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Section Title</label>
                    <input type="text" name="section_title" value="{{ $contact->section_title }}" 
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Contact Title</label>
                    <input type="text" name="contact_title" value="{{ $contact->contact_title }}" 
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Section Description</label>
                <textarea name="section_description" rows="3" 
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">{{ $contact->section_description }}</textarea>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ $contact->email }}" 
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ $contact->phone }}" 
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                <textarea name="address" rows="2" 
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">{{ $contact->address }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Response Time</label>
                <input type="text" name="response_time" value="{{ $contact->response_time }}" 
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none">
            </div>
        </div>
        
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                <i class="fas fa-save mr-2"></i>Update Settings
            </button>
        </div>
    </form>
</div>
@endsection