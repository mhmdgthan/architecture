@extends('admin.layout')

@section('title', 'Dashboard')
@section('subtitle', 'Welcome back! Here\'s what\'s happening with your architecture projects today.')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total Projects -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Projects</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['projects'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-folder text-blue-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded">
                <i class="fas fa-arrow-up"></i> 100%
            </span>
            <span class="text-xs text-gray-500 ml-2">Active</span>
        </div>
    </div>

    <!-- Total Services -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Services</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['services'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-briefcase text-green-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded">
                <i class="fas fa-arrow-up"></i> Available
            </span>
            <span class="text-xs text-gray-500 ml-2">Services</span>
        </div>
    </div>

    <!-- New Messages -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">New Messages</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['unread_messages'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-envelope text-yellow-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-yellow-600 bg-yellow-50 px-2 py-1 rounded">
                <i class="fas fa-clock"></i> Unread
            </span>
            <span class="text-xs text-gray-500 ml-2">Messages</span>
        </div>
    </div>

    <!-- Total Messages -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Messages</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['messages'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-comments text-purple-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded">
                <i class="fas fa-chart-line"></i> All Time
            </span>
            <span class="text-xs text-gray-500 ml-2">Total</span>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Monthly Activity Chart -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Monthly Activity</h3>
            <div class="flex gap-2">
                <button id="monthBtn" class="px-4 py-2 text-sm text-white bg-blue-500 rounded-lg">
                    6 Months
                </button>
                <button id="yearBtn" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition">
                    Year
                </button>
            </div>
        </div>

        <!-- Chart -->
        <div class="h-80">
            <canvas id="activityChart"></canvas>
        </div>

        <div class="flex items-center justify-center gap-6 mt-4">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-blue-400 rounded-full"></span>
                <span class="text-sm text-gray-600">New Projects</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-cyan-400 rounded-full"></span>
                <span class="text-sm text-gray-600">Messages</span>
            </div>
        </div>
    </div>

    <!-- Activity Summary -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6">This Month</h3>
        
        <div class="space-y-6">
            <div>
                <p class="text-sm text-gray-500 mb-2">New Projects</p>
                <h4 class="text-3xl font-bold text-gray-800">{{ $monthly_projects }}</h4>
                <p class="text-xs text-green-600 mt-1">+{{ $monthly_projects }} from last month</p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-2">New Messages</p>
                <h4 class="text-3xl font-bold text-gray-800">{{ $monthly_messages }}</h4>
                <p class="text-xs text-blue-600 mt-1">+{{ $monthly_messages }} from last month</p>
            </div>
        </div>

        <!-- Mini Bar Chart -->
        <div class="mt-6">
            <p class="text-sm text-gray-500 mb-3">Last 7 Days Activity</p>
            <div class="h-20 flex items-end justify-between space-x-1">
                @php
                    $heights = [60, 80, 45, 90, 70, 55, 85];
                @endphp
                @foreach($heights as $height)
                <div class="bg-blue-400 rounded-t flex-1" style="height: {{ $height }}%"></div>
                @endforeach
            </div>
            <div class="grid grid-cols-7 gap-1 text-center text-xs text-gray-500 mt-2">
                <div>Mo</div>
                <div>Tu</div>
                <div>We</div>
                <div>Th</div>
                <div>Fr</div>
                <div>Sa</div>
                <div>Su</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Messages -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Recent Messages</h3>
            <a href="{{ route('admin.contacts.index') }}" class="text-sm text-blue-600 hover:text-blue-700">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @forelse($recent_messages as $message)
            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-blue-600"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">{{ $message->name }}</p>
                    <p class="text-xs text-gray-500">{{ $message->email }} • {{ $message->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-xs font-semibold {{ $message->is_read ? 'text-green-600 bg-green-50' : 'text-yellow-600 bg-yellow-50' }} px-2 py-1 rounded">
                    {{ $message->is_read ? 'Read' : 'New' }}
                </span>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-inbox text-gray-300 text-3xl mb-3"></i>
                <p class="text-gray-500">No messages yet</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Projects -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Recent Projects</h3>
            <a href="{{ route('admin.projects.index') }}" class="text-sm text-blue-600 hover:text-blue-700">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @forelse($recent_projects->take(5) as $project)
            <div class="flex items-center space-x-3">
                @if($project->featured_image)
                    <img src="{{ Vite::asset($project->featured_image) }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
                @elseif($project->images && is_array($project->images) && count($project->images) > 0)
                    <img src="{{ Vite::asset($project->images[0]) }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
                @else
                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                        <i class="fas fa-image text-gray-400"></i>
                    </div>
                @endif
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">{{ $project->title }}</p>
                    <p class="text-xs text-gray-500">{{ $project->category ?? 'Architecture' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500">{{ $project->created_at->format('M d') }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-folder-open text-gray-300 text-3xl mb-3"></i>
                <p class="text-gray-500">No projects yet</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let activityChart;

// Chart data
const chartData = {
    months: {
        labels: @json($chart_data['months']['labels']),
        projects: @json($chart_data['months']['projects']),
        messages: @json($chart_data['months']['messages'])
    },
    year: {
        labels: @json($chart_data['year']['labels']),
        projects: @json($chart_data['year']['projects']),
        messages: @json($chart_data['year']['messages'])
    }
};

function initChart(period = 'months') {
    const ctx = document.getElementById('activityChart');
    if (activityChart) {
        activityChart.destroy();
    }
    
    const data = chartData[period];
    
    activityChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'New Projects',
                data: data.projects,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Messages',
                data: data.messages,
                borderColor: 'rgb(34, 211, 238)',
                backgroundColor: 'rgba(34, 211, 238, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        display: true
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Initialize chart
document.addEventListener('DOMContentLoaded', function() {
    initChart('months');
    
    // Button handlers
    document.getElementById('monthBtn').addEventListener('click', function() {
        this.className = 'px-4 py-2 text-sm text-white bg-blue-500 rounded-lg';
        document.getElementById('yearBtn').className = 'px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition';
        initChart('months');
    });
    
    document.getElementById('yearBtn').addEventListener('click', function() {
        this.className = 'px-4 py-2 text-sm text-white bg-blue-500 rounded-lg';
        document.getElementById('monthBtn').className = 'px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition';
        initChart('year');
    });
});
</script>
@endsection