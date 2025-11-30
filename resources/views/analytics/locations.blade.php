@extends('layouts.admin')

@section('title', 'Location Analytics')

@section('content')
    <div class="bg-[#d10000] text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">Scholar Analytics & Reports</h1>
        <p class="text-red-100">Filter scholars by category and export reports for printing</p>
    </div>

    <!-- Filter Controls -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <form method="GET" action="{{ route('analytics.locations') }}" id="filterForm">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-4">
                <!-- City/Municipality Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">🏙️ City/Municipality</label>
                    <select name="city" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#d10000] text-sm">
                        <option value="">All Cities</option>
                        @foreach($filterOptions['cities'] as $city)
                            <option value="{{ $city }}" {{ $currentFilters['city'] == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Year Level Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">📅 Year Level</label>
                    <select name="year_level" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#d10000] text-sm">
                        <option value="">All Year Levels</option>
                        @foreach($filterOptions['year_levels'] as $year)
                            <option value="{{ $year }}" {{ $currentFilters['year_level'] == $year ? 'selected' : '' }}>Year {{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Course Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">📚 Course</label>
                    <select name="course" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#d10000] text-sm">
                        <option value="">All Courses</option>
                        @foreach($filterOptions['courses'] as $course)
                            <option value="{{ $course }}" {{ $currentFilters['course'] == $course ? 'selected' : '' }}>{{ $course }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Scholarship Type Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">🎓 Scholarship Type</label>
                    <select name="scholarship_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#d10000] text-sm">
                        <option value="">All Types</option>
                        @foreach($filterOptions['scholarship_types'] as $type)
                            <option value="{{ $type }}" {{ $currentFilters['scholarship_type'] == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">📊 Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#d10000] text-sm">
                        <option value="">All Status</option>
                        <option value="active" {{ $currentFilters['status'] == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="graduated" {{ $currentFilters['status'] == 'graduated' ? 'selected' : '' }}>Graduated</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 items-center justify-between">
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#d10000] hover:bg-[#b10000] text-white px-4 py-2 rounded-md font-medium text-sm">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                    <a href="{{ route('analytics.locations') }}" class="inline-flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md font-medium text-sm">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>

                <!-- Export Button -->
                <button type="button" id="exportBtn" class="inline-flex items-center gap-2 bg-[#009933] hover:bg-[#007722] text-white px-6 py-2 rounded-md font-medium">
                    📥 Export / Print
                </button>
            </div>
        </form>

        <!-- Results Count -->
        <div id="resultsCount" class="mt-4 pt-4 border-t border-gray-200">
            <div class="flex items-center gap-4 text-sm">
                <span class="font-semibold text-gray-700">Showing:</span>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full">{{ $scholars->count() }} scholars</span>
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full">{{ $scholarsWithLocation->count() }} with location data</span>
                @if(array_filter($currentFilters))
                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">Filtered</span>
                @endif
            </div>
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
                <!-- Pass current filters -->
                <input type="hidden" name="city" value="{{ $currentFilters['city'] }}">
                <input type="hidden" name="year_level" value="{{ $currentFilters['year_level'] }}">
                <input type="hidden" name="course" value="{{ $currentFilters['course'] }}">
                <input type="hidden" name="scholarship_type" value="{{ $currentFilters['scholarship_type'] }}">
                <input type="hidden" name="status" value="{{ $currentFilters['status'] }}">

                <!-- Current Filter Summary -->
                @if(array_filter($currentFilters))
                <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800 font-medium mb-1">Active Filters:</p>
                    <div class="flex flex-wrap gap-2 text-xs">
                        @if($currentFilters['city'])<span class="bg-blue-200 text-blue-800 px-2 py-1 rounded">City: {{ $currentFilters['city'] }}</span>@endif
                        @if($currentFilters['year_level'])<span class="bg-blue-200 text-blue-800 px-2 py-1 rounded">Year {{ $currentFilters['year_level'] }}</span>@endif
                        @if($currentFilters['course'])<span class="bg-blue-200 text-blue-800 px-2 py-1 rounded">{{ $currentFilters['course'] }}</span>@endif
                        @if($currentFilters['scholarship_type'])<span class="bg-blue-200 text-blue-800 px-2 py-1 rounded">{{ $currentFilters['scholarship_type'] }}</span>@endif
                        @if($currentFilters['status'])<span class="bg-blue-200 text-blue-800 px-2 py-1 rounded">{{ ucfirst($currentFilters['status']) }}</span>@endif
                    </div>
                </div>
                @else
                <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600">Exporting <strong>all {{ $scholars->count() }} scholars</strong>. Use filters above to narrow down results.</p>
                </div>
                @endif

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
                            <input type="checkbox" name="columns[]" value="course" checked class="text-[#009933]">
                            <span class="text-sm">Course</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="year_level" checked class="text-[#009933]">
                            <span class="text-sm">Year Level</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="location" class="text-[#009933]">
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
                            <input type="checkbox" name="columns[]" value="scholarship_type" checked class="text-[#009933]">
                            <span class="text-sm">Scholarship Type</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="scholarship_amount" class="text-[#009933]">
                            <span class="text-sm">Amount</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="status" checked class="text-[#009933]">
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
    @if($isFiltered ?? false)
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-blue-800">
            <i class="fas fa-info-circle mr-1"></i>
            Charts below show data for <strong>{{ $scholars->count() }} filtered scholar(s)</strong> only.
            <a href="{{ route('analytics.locations') }}" class="underline ml-1">Clear filters</a> to see all data.
        </p>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Status Distribution Chart -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">📈 Scholar Status Distribution</h3>
            <div class="flex justify-center">
                <div style="max-width: 280px; max-height: 280px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Scholarship Distribution Chart -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">💰 Scholarships by Type</h3>
            <div style="max-height: 280px;">
                <canvas id="scholarshipChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Charts -->
    @if(count($stats['by_course'] ?? []) > 0)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">📚 Scholars by Course</h3>
            <div style="max-height: 250px;">
                <canvas id="courseChart"></canvas>
            </div>
        </div>
    @endif

    @if(count($stats['by_city'] ?? []) > 0)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">🏙️ Scholars by City/Municipality</h3>
            <div style="max-height: 250px;">
                <canvas id="cityChart"></canvas>
            </div>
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

        const statsData = {!! json_encode($stats) !!};

        // Calculate total for percentages
        const totalScholars = statsData.active + statsData.graduated;

        // Status Distribution Chart (Doughnut with Percentages)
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
                    cutout: '50%',
                    plugins: {
                        legend: { 
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    return data.labels.map((label, i) => {
                                        const value = data.datasets[0].data[i];
                                        const percentage = totalScholars > 0 ? ((value / totalScholars) * 100).toFixed(1) : 0;
                                        return {
                                            text: `${label}: ${value} (${percentage}%)`,
                                            fillStyle: data.datasets[0].backgroundColor[i],
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const percentage = totalScholars > 0 ? ((value / totalScholars) * 100).toFixed(1) : 0;
                                    return `${context.label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Scholarship Type Distribution Chart (Horizontal Bar with Percentages)
        const scholarshipCtx = document.getElementById('scholarshipChart')?.getContext('2d');
        if (scholarshipCtx && Object.keys(statsData.by_scholarship).length > 0) {
            const scholarshipData = Object.entries(statsData.by_scholarship);
            const scholarshipTotal = scholarshipData.reduce((sum, [, count]) => sum + count, 0);
            const colors = [
                '#d10000', '#009933', '#f59e0b', '#3b82f6', '#8b5cf6', '#ec4899', '#14b8a6', '#f97316'
            ];
            
            new Chart(scholarshipCtx, {
                type: 'bar',
                data: {
                    labels: scholarshipData.map(([type]) => type.length > 25 ? type.substring(0, 25) + '...' : type),
                    datasets: [{
                        label: 'Scholars',
                        data: scholarshipData.map(([, count]) => count),
                        backgroundColor: colors.slice(0, scholarshipData.length),
                        borderRadius: 4,
                        borderSkipped: false,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const percentage = scholarshipTotal > 0 ? ((value / scholarshipTotal) * 100).toFixed(1) : 0;
                                    return `${value} scholars (${percentage}%)`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: { 
                            beginAtZero: true, 
                            ticks: { stepSize: 1 },
                            grid: { display: false }
                        },
                        y: {
                            ticks: { font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Course Distribution Chart
        const courseCtx = document.getElementById('courseChart')?.getContext('2d');
        if (courseCtx && Object.keys(statsData.by_course).length > 0) {
            const courseData = Object.entries(statsData.by_course);
            const courseTotal = courseData.reduce((sum, [, count]) => sum + count, 0);
            new Chart(courseCtx, {
                type: 'bar',
                data: {
                    labels: courseData.map(([course]) => course.length > 15 ? course.substring(0, 15) + '...' : course),
                    datasets: [{
                        label: 'Scholars',
                        data: courseData.map(([, count]) => count),
                        backgroundColor: chartColors.success,
                        borderRadius: 4,
                        borderSkipped: false,
                        barThickness: 25
                    }]
                },
                options: {
                    indexAxis: 'x',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const percentage = courseTotal > 0 ? ((value / courseTotal) * 100).toFixed(1) : 0;
                                    return `${value} scholars (${percentage}%)`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { display: false } },
                        x: { ticks: { font: { size: 10 } }, grid: { display: false } }
                    }
                }
            });
        }

        // City/Municipality Distribution Chart
        const cityCtx = document.getElementById('cityChart')?.getContext('2d');
        if (cityCtx && Object.keys(statsData.by_city || {}).length > 0) {
            const cityData = Object.entries(statsData.by_city);
            const cityTotal = cityData.reduce((sum, [, count]) => sum + count, 0);
            new Chart(cityCtx, {
                type: 'bar',
                data: {
                    labels: cityData.map(([city]) => city || 'Unknown'),
                    datasets: [{
                        label: 'Scholars',
                        data: cityData.map(([, count]) => count),
                        backgroundColor: chartColors.primary,
                        borderRadius: 4,
                        borderSkipped: false,
                        barThickness: 25
                    }]
                },
                options: {
                    indexAxis: 'x',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const percentage = cityTotal > 0 ? ((value / cityTotal) * 100).toFixed(1) : 0;
                                    return `${value} scholars (${percentage}%)`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { display: false } },
                        x: { ticks: { font: { size: 10 } }, grid: { display: false } }
                    }
                }
            });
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

        // Auto-submit filter on change (optional - for instant filtering)
        document.querySelectorAll('#filterForm select').forEach(select => {
            select.addEventListener('change', () => {
                // Optional: auto-submit on change
                // document.getElementById('filterForm').submit();
            });
        });
    </script>
@endsection