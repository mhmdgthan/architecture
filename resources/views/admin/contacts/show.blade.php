@extends('admin.layout')

@section('title', 'Contact Message')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Contact Message</h1>
        <a href="{{ route('admin.contacts.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to Messages
        </a>
    </div>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                <p class="text-lg text-gray-900">{{ $message->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <p class="text-lg text-gray-900">
                    <a href="mailto:{{ $message->email }}" class="text-blue-600 hover:underline">{{ $message->email }}</a>
                </p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-900 whitespace-pre-wrap">{{ $message->message }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $message->is_read ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $message->is_read ? 'Read' : 'Unread' }}
                </span>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Received</label>
                <p class="text-lg text-gray-900">{{ $message->created_at->setTimezone('Asia/Jakarta')->format('F d, Y \a\t g:i A') }} WIB</p>
            </div>
        </div>

        <div class="flex space-x-4">
            <form action="{{ route('admin.contacts.destroy', $message) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure you want to delete this message?')">
                    Delete Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection