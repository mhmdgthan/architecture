@extends('admin.layout')

@section('title', 'About & Hero Settings')
@section('subtitle', 'Manage your website content and hero slider')

@section('content')
<form method="POST" action="{{ route('admin.about-hero.update') }}" enctype="multipart/form-data">
    @csrf
    
    <div class="space-y-6">
        <!-- About Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-6">
                <i class="fas fa-info-circle text-blue-600 mr-3 text-xl"></i>
                <h3 class="text-lg font-semibold text-gray-900">About Section</h3>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">About Title</label>
                    <input type="text" name="about_title" value="{{ App\Models\AboutHero::get('about_title', 'WHO WE ARE') }}" 
                           placeholder="e.g., WHO WE ARE"
                           class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none transition">
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-lightbulb mr-1"></i>This will be displayed as the main heading
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">About Description</label>
                    <textarea name="about_description" rows="4" id="aboutDesc"
                              placeholder="Describe your company's mission and values..."
                              class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none resize-none transition">{{ App\Models\AboutHero::get('about_description', 'A full end-to-end construction company dedicated to bringing your vision to life from the ground up.') }}</textarea>
                    <div class="flex items-center justify-between mt-1">
                        <p class="text-xs text-gray-500">Keep it concise and engaging</p>
                        <span class="text-xs text-gray-400 font-mono"><span id="charCount">0</span> characters</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Slider Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <i class="fas fa-images text-blue-600 mr-3 text-xl"></i>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">Hero Slider</h3>
                        <p class="text-sm text-gray-500">Kelola slide untuk halaman about</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-sm font-semibold rounded-full">
                        <i class="fas fa-layer-group mr-1"></i>{{ count($slides) }} Slides
                    </span>
                    <button type="button" onclick="addSlide()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                        <i class="fas fa-plus mr-2"></i>Tambah Slide
                    </button>
                </div>
            </div>
            
            <div id="slides-container" class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-5">
                @if(count($slides) > 0)
                    @foreach($slides as $slide)
                    <div class="slide-item border-2 border-gray-200 rounded-lg overflow-hidden hover:border-blue-300 transition" data-slide-id="{{ $slide['id'] }}">
                        <div class="bg-gray-50 p-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <span class="w-8 h-8 bg-blue-600 text-white rounded-lg flex items-center justify-center text-sm font-bold mr-2">{{ $slide['id'] }}</span>
                                    <h4 class="font-semibold text-gray-800">Slide {{ $slide['id'] }}</h4>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $slide['image'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        <i class="fas {{ $slide['image'] ? 'fa-check' : 'fa-exclamation' }} mr-1"></i>
                                        {{ $slide['image'] ? 'Active' : 'Empty' }}
                                    </span>
                                    @if(count($slides) > 1)
                                    <button type="button" onclick="deleteSlide({{ $slide['id'] }})" class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded transition" title="Hapus Slide">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="aspect-video bg-gray-100 relative overflow-hidden border-b border-gray-200">
                            @if($slide['image'])
                                @if(str_starts_with($slide['image'], 'uploads/'))
                                    <img src="{{ asset($slide['image']) }}?v={{ time() }}" alt="Slide {{ $slide['id'] }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ Vite::asset($slide['image']) }}" alt="Slide {{ $slide['id'] }}" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center group">
                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity flex items-center space-x-2">
                                        <i class="fas fa-search-plus text-white text-xl"></i>
                                        <i class="fas fa-edit text-white text-xl"></i>
                                    </div>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center h-full text-gray-400">
                                    <i class="fas fa-image text-5xl mb-3"></i>
                                    <p class="text-sm font-medium">No image uploaded</p>
                                    <p class="text-xs">Upload below</p>
                                    <div class="mt-2">
                                        <i class="fas fa-edit text-blue-500 text-lg" title="Edit slide"></i>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="p-4 space-y-3">
                            <div class="space-y-3 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Slide Title</label>
                                    <input type="text" name="slides[{{ $slide['id'] }}][title]" 
                                           value="{{ $slide['title'] }}" 
                                           placeholder="e.g., Based in Jakarta, Shaping Southeast Asia"
                                           class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Slide Description</label>
                                    <textarea name="slides[{{ $slide['id'] }}][description]" rows="2" 
                                              placeholder="Brief description for this slide..."
                                              class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:border-blue-500 focus:outline-none resize-none">{{ $slide['description'] }}</textarea>
                                </div>
                            </div>
                            
                            <label class="block">
                                <span class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                    <i class="fas fa-cloud-upload-alt text-blue-600 mr-2"></i>
                                    Upload New Image
                                </span>
                                <input type="file" name="slides[{{ $slide['id'] }}][image]" accept="image/*" 
                                       class="w-full border-2 border-dashed border-gray-300 rounded-lg px-3 py-3 text-sm focus:border-blue-500 focus:outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                            </label>
                            
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <p class="text-xs text-blue-700 font-medium flex items-start">
                                    <i class="fas fa-info-circle mr-2 mt-0.5"></i>
                                    <span>
                                        <strong>Recommended:</strong> 1920x1080px (16:9)<br>
                                        <strong>Max size:</strong> 5MB | JPG, PNG, GIF
                                    </span>
                                </p>
                            </div>
                            
                            @if($slide['image'])
                            <div class="flex items-center justify-between text-xs pt-2 border-t border-gray-200">
                                <span class="text-green-600 font-medium flex items-center">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Image uploaded
                                </span>
                                <div class="flex items-center space-x-2">
                                    <span class="text-gray-500">Click above to replace</span>
                                    <i class="fas fa-edit text-blue-500" title="Edit image"></i>
                                </div>
                            </div>
                            @else
                            <div class="flex items-center justify-center text-xs pt-2 border-t border-gray-200">
                                <span class="text-orange-600 font-medium flex items-center">
                                    <i class="fas fa-upload mr-1"></i>
                                    Ready to upload
                                    <i class="fas fa-edit text-blue-500 ml-2" title="Edit slide"></i>
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-600 mb-2">Belum ada slide</h3>
                        <p class="text-gray-500 mb-4">Klik tombol "Tambah Slide" untuk membuat slide pertama</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Submit Button -->
        <div class="flex items-center justify-end space-x-3">
            <button type="button" onclick="window.location.reload()" class="px-5 py-2.5 text-gray-700 bg-white border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium">
                <i class="fas fa-times mr-2"></i>Cancel
            </button>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold shadow-lg">
                <i class="fas fa-save mr-2"></i>Save All Changes
            </button>
        </div>
    </div>
</form>

<script>
// Character counter
const textarea = document.getElementById('aboutDesc');
const charCount = document.getElementById('charCount');

function updateCharCount() {
    charCount.textContent = textarea.value.length;
}

textarea.addEventListener('input', updateCharCount);
updateCharCount();

// Add new slide
function addSlide() {
    console.log('Adding slide...');
    fetch('{{ route("admin.about-hero.add-slide") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        console.log('Success:', data);
        location.reload();
    })
    .catch(error => {
        console.error('Error:', error);
        location.reload();
    });
}

// Delete slide using universal modal
function deleteSlide(slideId) {
    console.log('Delete slide clicked:', slideId);
    console.log('window.deleteItem exists:', typeof window.deleteItem);
    
    if (typeof window.deleteItem === 'function') {
        window.deleteItem(
            'Delete Slide',
            'Are you sure you want to delete this slide? All data including the image, title, and description will be permanently removed.',
            function() {
                console.log('Deleting slide:', slideId);
                
                const slideCard = document.querySelector(`[data-slide-id="${slideId}"]`);
                if (slideCard) {
                    slideCard.style.opacity = '0.5';
                    slideCard.style.pointerEvents = 'none';
                }
                
                fetch(`/admin/about-hero/slide/${slideId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (slideCard) slideCard.remove();
                    updateSlideCounter();
                    setTimeout(() => location.reload(), 500);
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    if (slideCard) {
                        slideCard.style.opacity = '1';
                        slideCard.style.pointerEvents = 'auto';
                    }
                    location.reload();
                });
            }
        );
    } else {
        // Fallback to form submission if modal not available
        if (confirm('Are you sure you want to delete this slide?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/about-hero/slide/${slideId}`;
            form.innerHTML = `
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
}

// Update slide counter
function updateSlideCounter() {
    const remainingSlides = document.querySelectorAll('.slide-item').length;
    const counter = document.querySelector('.bg-blue-100 .fas.fa-layer-group').parentElement;
    if (counter) {
        counter.innerHTML = `<i class="fas fa-layer-group mr-1"></i>${remainingSlides} Slides`;
    }
}
</script>
@endsection