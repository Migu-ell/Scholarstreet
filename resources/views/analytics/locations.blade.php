@extends('layouts.admin')

@section('title', 'Location Analytics')

@section('content')
    <div class="bg-[#d10000] text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">Scholar Analytics & Location Tracking</h1>
        <p class="text-red-100">Comprehensive analytics with geographic distribution and statistical charts</p>
    </div>

    <!-- Search & Export Controls -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="flex flex-col md:flex-row gap-4 items-end">
            <!-- Search Input -->
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">🔍 Search Scholars</label>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by name, city, province, or address..."
                    value="{{ $searchTerm ?? '' }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#009933]"
                >
                <p class="text-xs text-gray-500 mt-1">Results update automatically as you type</p>
            </div>

            <!-- Export Button -->
            <div>
                <button
                    id="exportBtn"
                    class="inline-flex items-center gap-2 bg-[#009933] hover:bg-[#007722] text-white px-6 py-2.5 rounded-md font-medium whitespace-nowrap"
                >
                    📥 Export / Print
                </button>
            </div>
        </div>

        <!-- Results Count -->
        <div id="resultsCount" class="mt-4 text-sm text-gray-600">
            <strong>Showing:</strong> <span id="countText">{{ $scholars->count() }} scholars ({{ $scholarsWithLocation->count() }} with location data)</span>
        </div>
    </div>

    <!-- Export Modal -->
    <div id="exportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl p-6 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold">📥 Export Scholar Data</h3>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>

            <form id="exportForm" action="{{ route('analytics.locations.export') }}" method="GET" target="_blank">
                <input type="hidden" name="search" id="exportSearch" value="{{ $searchTerm ?? '' }}">

                <!-- Format Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Export Format</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="format" value="pdf" checked class="text-[#009933]">
                            <span>📄 PDF / Print</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="format" value="excel" class="text-[#009933]">
                            <span>📊 Excel (CSV)</span>
                        </label>
                    </div>
                </div>

                <!-- Column Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Select Columns to Export</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="name" checked class="text-[#009933]">
                            <span class="text-sm">Full Name</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="student_id" class="text-[#009933]">
                            <span class="text-sm">Student ID</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="email" checked class="text-[#009933]">
                            <span class="text-sm">Email</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="phone" checked class="text-[#009933]">
                            <span class="text-sm">Phone Number</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="location" checked class="text-[#009933]">
                            <span class="text-sm">Full Address</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="city" class="text-[#009933]">
                            <span class="text-sm">City</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="province" class="text-[#009933]">
                            <span class="text-sm">Province</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="scholarship_type" class="text-[#009933]">
                            <span class="text-sm">Scholarship Type</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="scholarship_amount" class="text-[#009933]">
                            <span class="text-sm">Amount</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="status" class="text-[#009933]">
                            <span class="text-sm">Status</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="coordinates" class="text-[#009933]">
                            <span class="text-sm">Coordinates</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 justify-end">
                    <button type="button" id="cancelExport" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-[#009933] hover:bg-[#007722] text-white rounded-md font-medium">
                        Generate Export
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Status Distribution Chart -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">📈 Scholar Status Distribution</h3>
            <canvas id="statusChart" height="200"></canvas>
        </div>

        <!-- Scholarship Distribution Chart -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">💰 Scholarships by Type</h3>
            <canvas id="scholarshipChart" height="200"></canvas>
        </div>
    </div>

    <!-- Additional Charts -->
    @if(count($stats['by_course'] ?? []) > 0)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">📚 Scholars by Course</h3>
            <canvas id="courseChart" height="100"></canvas>
        </div>
    @endif

    @if(count($stats['by_region'] ?? []) > 0)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">🗺️ Scholars by Region</h3>
            <canvas id="regionChart" height="100"></canvas>
        </div>
    @endif

    <!-- Content Area (will be updated via AJAX for search) -->
    <div id="contentArea">
        @include('analytics.partials.location-results', ['scholars' => $scholars, 'scholarsByRegion' => $scholarsByRegion])
    </div>

    <div class="flex flex-wrap gap-3 mt-10">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-md">🏠 Dashboard</a>
        <a href="{{ route('scholars.index') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-md">👥 View Scholars</a>
        <a href="{{ route('scholars.create') }}" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md">➕ Add Scholar</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        // Chart.js initialization with data
        const chartColors = {
            primary: '#d10000',
            success: '#009933',
            warning: '#f59e0b',
            info: '#3b82f6'
        };
    </script>
    <script>
        const statsData = {!! json_encode($stats) !!};

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart')?.getContext('2d');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'Graduated'],
                    datasets: [{
                        data: [statsData.active, statsData.graduated],
                        backgroundColor: [chartColors.success, chartColors.info],
                        borderColor: ['#fff', '#fff'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }

        // Scholarship Type Distribution Chart
        const scholarshipCtx = document.getElementById('scholarshipChart')?.getContext('2d');
        if (scholarshipCtx && Object.keys(statsData.by_scholarship).length > 0) {
            const scholarshipData = Object.entries(statsData.by_scholarship);
            const colors = [
                '#d10000', '#009933', '#f59e0b', '#3b82f6', '#8b5cf6', '#ec4899'
            ];
            
            new Chart(scholarshipCtx, {
                type: 'bar',
                data: {
                    labels: scholarshipData.map(([type]) => type),
                    datasets: [{
                        label: 'Number of Scholars',
                        data: scholarshipData.map(([, count]) => count),
                        backgroundColor: colors.slice(0, scholarshipData.length),
                        borderRadius: 5,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        // Course Distribution Chart
        const courseCtx = document.getElementById('courseChart')?.getContext('2d');
        if (courseCtx && Object.keys(statsData.by_course).length > 0) {
            const courseData = Object.entries(statsData.by_course);
            new Chart(courseCtx, {
                type: 'bar',
                data: {
                    labels: courseData.map(([course]) => course.substring(0, 20)),
                    datasets: [{
                        label: 'Number of Scholars',
                        data: courseData.map(([, count]) => count),
                        backgroundColor: chartColors.success,
                        borderRadius: 5,
                        borderSkipped: false
                    }]
                },
                options: {
                    indexAxis: 'x',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        // Region Distribution Chart
        const regionCtx = document.getElementById('regionChart')?.getContext('2d');
        if (regionCtx && Object.keys(statsData.by_region).length > 0) {
            const regionData = Object.entries(statsData.by_region);
            new Chart(regionCtx, {
                type: 'bar',
                data: {
                    labels: regionData.map(([region]) => region || 'Unknown'),
                    datasets: [{
                        label: 'Number of Scholars',
                        data: regionData.map(([, count]) => count),
                        backgroundColor: chartColors.primary,
                        borderRadius: 5,
                        borderSkipped: false
                    }]
                },
                options: {
                    indexAxis: 'x',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        // Search functionality
        let searchTimeout;
        const searchInput = document.getElementById('searchInput');
        const contentArea = document.getElementById('contentArea');
        const countText = document.getElementById('countText');
        const initialSearchTerm = searchInput.dataset.initialSearch || '';

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();

            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 800);
        });

        async function performSearch(query) {
            try {
                const currentSearch = new URLSearchParams(window.location.search).get('search') || '';
                
                if (query === currentSearch) {
                    return;
                }

                const url = new URL(window.location.href);
                
                if (query === '') {
                    url.searchParams.delete('search');
                } else {
                    url.searchParams.set('search', query);
                }

                window.location.href = url.toString();

            } catch (error) {
                console.error('Search error:', error);
            }
        }

        // Export modal
        const exportBtn = document.getElementById('exportBtn');
        const exportModal = document.getElementById('exportModal');
        const closeModal = document.getElementById('closeModal');
        const cancelExport = document.getElementById('cancelExport');

        exportBtn.addEventListener('click', () => {
            exportModal.classList.remove('hidden');
        });

        closeModal.addEventListener('click', () => {
            exportModal.classList.add('hidden');
        });

        cancelExport.addEventListener('click', () => {
            exportModal.classList.add('hidden');
        });

        exportModal.addEventListener('click', (e) => {
            if (e.target === exportModal) {
                exportModal.classList.add('hidden');
            }
        });
    </script>
@endsection