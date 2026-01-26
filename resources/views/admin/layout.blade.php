<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Papan CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar {
            background: white;
        }
        
        .sidebar-link {
            transition: all 0.3s ease;
        }
        
        .sidebar-link:hover {
            background: #f9fafb;
            transform: translateX(5px);
        }
        
        .sidebar-link.active {
            background: #eff6ff;
            color: #2563eb;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        }
        
        .stat-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        }
        
        .stat-card.blue {
            border-left-color: #2563eb;
        }
        
        .stat-card.green {
            border-left-color: #10b981;
        }
        
        .stat-card.orange {
            border-left-color: #f59e0b;
        }
        
        .stat-card.red {
            border-left-color: #ef4444;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .animate-slide-in {
            animation: slideInDown 0.5s ease-out;
        }
        
        @keyframes slideInDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .sidebar-mobile {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .sidebar-mobile.open {
            transform: translateX(0);
        }
        
        .overlay {
            display: none;
        }
        
        .overlay.show {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Mobile Overlay -->
    <div id="overlay" class="overlay fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" onclick="toggleSidebar()"></div>
    
    <!-- Top Navbar -->
    <nav class="fixed top-0 left-0 lg:left-64 right-0 bg-white border-b border-gray-200 z-30 h-16">
        <div class="flex items-center justify-between h-full px-4 lg:px-6">
            <!-- Mobile Menu Button -->
            <button onclick="toggleSidebar()" class="lg:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-bars text-lg"></i>
            </button>
            
            <!-- Dark/Light Mode Toggle -->
            <div class="flex-1 max-w-md mx-4">
            </div>
            
            <!-- Right Side -->
            <div class="flex items-center space-x-3">
                <!-- Message Notification -->
                @php
                    $unreadCount = App\Models\Message::where('is_read', false)->count();
                @endphp
                <a href="{{ route('admin.contacts.index') }}" class="relative p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-envelope text-lg"></i>
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>
                
                <!-- Profile -->
                <div class="flex items-center space-x-2 bg-gray-50 px-3 py-2 rounded-lg">
                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=2563eb&color=fff" 
                         class="w-8 h-8 rounded-full" alt="{{ auth()->user()->name }}">
                    <div class="hidden sm:block">
                        <p class="font-semibold text-xs text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar sidebar-mobile fixed left-0 top-0 h-full w-64 bg-white border-r border-gray-200 shadow-2xl z-50 lg:transform-none lg:translate-x-0">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shadow-lg">
                    <img src="{{ Vite::asset('resources/images/header/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Papan</h1>
                    <p class="text-xs text-gray-500">Architecture CMS</p>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="p-4">
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('admin.about-hero.index') }}" class="sidebar-link {{ request()->routeIs('admin.about-hero.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-info-circle w-5"></i>
                    <span class="font-medium">About</span>
                </a>
                
                <a href="{{ route('admin.projects.index') }}" class="sidebar-link {{ request()->routeIs('admin.projects.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-folder w-5"></i>
                    <span class="font-medium">Projects</span>
                </a>
                
                <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-briefcase w-5"></i>
                    <span class="font-medium">Services</span>
                </a>
                
                <a href="{{ route('admin.contacts.index') }}" class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-envelope w-5"></i>
                    <span class="font-medium">Messages</span>
                </a>
                
                <a href="{{ route('admin.contact-settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.contact-settings.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-address-book w-5"></i>
                    <span class="font-medium">Contact Info</span>
                </a>
                
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sidebar-link w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span class="font-medium">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </aside>
    
    <!-- Main Content -->
  <main class="lg:ml-64 pt-20 lg:pt-24 px-4 lg:px-8 pb-8">
        
        <!-- Header -->
        <header class="mb-6 lg:mb-10">
            <div>
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">@yield('title', 'Welcome back, Admin!')</h2>
                <p class="text-gray-600 mt-1 text-sm lg:text-base">@yield('subtitle', 'Here\'s what\'s happening with your projects today.')</p>
            </div>
        </header>

        @if(session('success'))
            <div class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-slide-in">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-white hover:text-green-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-slide-in">
                <i class="fas fa-exclamation-circle text-xl"></i>
                <span class="font-medium">{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-white hover:text-red-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @yield('content')
        
    </main>
    
    <!-- Universal Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md mx-4 transform transition-all">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 id="deleteTitle" class="text-lg font-semibold text-gray-900">Delete Item</h3>
                    <p class="text-sm text-gray-500">This action cannot be undone</p>
                </div>
            </div>
            <p id="deleteMessage" class="text-gray-700 mb-6">Are you sure you want to delete this item? This action cannot be undone.</p>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                    Cancel
                </button>
                <button type="button" id="confirmDeleteBtn" onclick="confirmDelete()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    Delete
                </button>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle sidebar for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
        
        // Live search functionality
        let searchTimeout;
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        const searchContent = document.getElementById('searchContent');
        
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            
            clearTimeout(searchTimeout);
            
            if (query.length === 0) {
                searchResults.classList.add('hidden');
                return;
            }
            
            if (query.length < 2) {
                return;
            }
            
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });
        
        // Hide search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });
        
        function performSearch(query) {
            searchContent.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin text-gray-400"></i> Searching...</div>';
            searchResults.classList.remove('hidden');
            
            fetch(`/admin/search-api?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    displaySearchResults(data);
                })
                .catch(error => {
                    searchContent.innerHTML = '<div class="text-center py-4 text-red-500">Search failed</div>';
                });
        }
        
        function displaySearchResults(data) {
            let html = '';
            
            if (data.projects.length > 0) {
                html += '<div class="mb-4"><h4 class="font-semibold text-gray-800 mb-2"><i class="fas fa-folder text-blue-600 mr-2"></i>Projects</h4>';
                data.projects.forEach(project => {
                    html += `<a href="/admin/projects/${project.id}/edit" class="block p-2 hover:bg-gray-50 rounded text-sm">
                        <div class="font-medium text-gray-900">${project.title}</div>
                        <div class="text-gray-600">${project.category}</div>
                    </a>`;
                });
                html += '</div>';
            }
            
            if (data.services.length > 0) {
                html += '<div class="mb-4"><h4 class="font-semibold text-gray-800 mb-2"><i class="fas fa-briefcase text-green-600 mr-2"></i>Services</h4>';
                data.services.forEach(service => {
                    html += `<a href="/admin/services/${service.id}/edit" class="block p-2 hover:bg-gray-50 rounded text-sm">
                        <div class="font-medium text-gray-900">${service.title}</div>
                    </a>`;
                });
                html += '</div>';
            }
            
            if (data.contacts.length > 0) {
                html += '<div class="mb-4"><h4 class="font-semibold text-gray-800 mb-2"><i class="fas fa-envelope text-yellow-600 mr-2"></i>Messages</h4>';
                data.contacts.forEach(contact => {
                    html += `<a href="/admin/contacts/${contact.id}" class="block p-2 hover:bg-gray-50 rounded text-sm">
                        <div class="font-medium text-gray-900">${contact.name}</div>
                        <div class="text-gray-600">${contact.email}</div>
                    </a>`;
                });
                html += '</div>';
            }
            
            if (html === '') {
                html = '<div class="text-center py-4 text-gray-500">No results found</div>';
            }
            
            searchContent.innerHTML = html;
        }
        
        // Auto-hide notifications after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.animate-slide-in').forEach(notification => {
                notification.style.animation = 'slideInDown 0.5s ease-out reverse';
                setTimeout(() => notification.remove(), 500);
            });
        }, 5000);
        
        // Universal Delete Modal Functions
        let deleteCallback = null;
        
        function showDeleteModal(title, message, callback) {
            document.getElementById('deleteTitle').textContent = title;
            document.getElementById('deleteMessage').textContent = message;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
            deleteCallback = callback;
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            deleteCallback = null;
        }
        
        function confirmDelete() {
            if (deleteCallback) {
                deleteCallback();
            }
            closeDeleteModal();
        }
        
        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
        
        // Global delete function for easy use
        window.deleteItem = function(title, message, callback) {
            showDeleteModal(title, message, callback);
        };
    </script>
</body>
</html>