@extends('layouts.student')

@section('title', 'Analytics Dashboard')

@section('content')
    <div class="page-header mb-8">
        <h1 class="page-title">Analytics Dashboard 📊</h1>
        <p class="page-subtitle">View your scholarship claims by year, semester, and type</p>
    </div>

    <!-- Filter Controls -->
    <div class="card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; margin-bottom: 2rem;">
        <div class="flex items-center justify-between mb-4">
            <h3 style="font-size: 1rem; font-weight: 600; color: #1F2937; margin: 0;">
                <i class="fas fa-filter text-red-600 mr-2"></i>Filter Claims
            </h3>
            <p style="font-size: 0.85rem; color: #6B7280; margin: 0;">Select filters and click Apply</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 0.75rem;">Year</label>
                <select id="filterYear" style="width: 100%; padding: 0.75rem; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 0.9rem; background-color: white;">
                    <option value="">All Years</option>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 0.75rem;">Semester</label>
                <select id="filterSemester" style="width: 100%; padding: 0.75rem; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 0.9rem; background-color: white;">
                    <option value="">All Semesters</option>
                    <option value="1">Semester 1 (Aug - Dec)</option>
                    <option value="2">Semester 2 (Jan - May)</option>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 0.75rem;">Scholarship Type</label>
                <select id="filterScholarship" style="width: 100%; padding: 0.75rem; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 0.9rem; background-color: white;">
                    <option value="">All Types</option>
                </select>
            </div>
            <div style="display: flex; align-items: flex-end;">
                <button id="applyFilters" class="btn-primary" style="width: 100%; padding: 0.75rem; border-radius: 8px;">
                    <i class="fas fa-filter"></i> Apply Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-4 gap-6 mb-8">
        <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
            <div class="stat-label">Total Claims</div>
            <div class="stat-value" id="totalClaimsCount">0</div>
        </div>
        <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
            <div class="stat-label">Claimed ✓</div>
            <div class="stat-value" style="color: #16a34a;" id="claimedCount">0</div>
        </div>
        <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
            <div class="stat-label">Pending ⏱️</div>
            <div class="stat-value" style="color: #ca8a04;" id="pendingCount">0</div>
        </div>
        <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
            <div class="stat-label">Not Claimed ✗</div>
            <div class="stat-value" style="color: #dc2626;" id="notClaimedCount">0</div>
        </div>
    </div>

    <!-- Charts Section -->
    <div style="margin-bottom: 2rem;">
        <div style="margin-bottom: 1rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0 0 0.5rem 0;">
                <i class="fas fa-chart-line text-red-600 mr-2"></i>Claim Trends & Analysis
            </h2>
            <p style="font-size: 0.9rem; color: #6B7280; margin: 0;">Charts displayed with percentage breakdowns</p>
        </div>
        
        <div class="grid grid-2 gap-6">
            <!-- Claims by Year and Semester Chart -->
            <div class="card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
                <h3 style="font-size: 1.1rem; font-weight: 700; color: #1F2937; margin-bottom: 1rem; margin-top: 0;">
                    <i class="fas fa-chart-bar text-red-600 mr-2"></i>Claims by Year & Semester
                </h3>
                <canvas id="yearSemesterChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Claims by Scholarship Type Chart -->
            <div class="card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
                <h3 style="font-size: 1.1rem; font-weight: 700; color: #1F2937; margin-bottom: 1rem; margin-top: 0;">
                    <i class="fas fa-chart-pie text-red-600 mr-2"></i>Claims by Scholarship Type
                </h3>
                <canvas id="scholarshipTypeChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
        <h3 style="font-size: 1.1rem; font-weight: 700; color: #1F2937; margin-bottom: 1.5rem; margin-top: 0;">
            <i class="fas fa-table text-red-600 mr-2"></i>Claim Status Breakdown
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div style="background: #ECFDF5; border-left: 4px solid #16a34a; padding: 1.5rem; border-radius: 8px;">
                <div style="color: #065F46; font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">✓ Claimed</div>
                <div style="color: #16a34a; font-size: 1.75rem; font-weight: 700; margin-top: 0.75rem;" id="claimedDetail">0</div>
            </div>
            <div style="background: #FEF3C7; border-left: 4px solid #ca8a04; padding: 1.5rem; border-radius: 8px;">
                <div style="color: #92400E; font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">⏱️ Pending</div>
                <div style="color: #ca8a04; font-size: 1.75rem; font-weight: 700; margin-top: 0.75rem;" id="pendingDetail">0</div>
            </div>
            <div style="background: #FEE2E2; border-left: 4px solid #dc2626; padding: 1.5rem; border-radius: 8px;">
                <div style="color: #991B1B; font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">✗ Not Claimed</div>
                <div style="color: #dc2626; font-size: 1.75rem; font-weight: 700; margin-top: 0.75rem;" id="notClaimedDetail">0</div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let yearSemesterChart = null;
        let scholarshipTypeChart = null;

        // Load scholarship types for filtering
        fetch('/student/years')
            .then(r => r.json())
            .then(data => {
                const yearSelect = document.getElementById('filterYear');
                data.years.forEach(year => {
                    const option = document.createElement('option');
                    option.value = year;
                    option.textContent = year;
                    yearSelect.appendChild(option);
                });
            });

        // Load scholarship types
        function loadScholarshipTypes() {
            const scholarshipSelect = document.getElementById('filterScholarship');
            const initialTypes = {!! json_encode(array_keys($byCategory)) !!};
            initialTypes.forEach(type => {
                if (!Array.from(scholarshipSelect.options).some(o => o.value === type)) {
                    const option = document.createElement('option');
                    option.value = type;
                    option.textContent = type;
                    scholarshipSelect.appendChild(option);
                }
            });
        }

        // Apply filters and load data
        document.getElementById('applyFilters').addEventListener('click', function() {
            const year = document.getElementById('filterYear').value || new Date().getFullYear();
            const semester = document.getElementById('filterSemester').value || '';
            const scholarshipType = document.getElementById('filterScholarship').value || '';

            let url = `/student/analytics?year=${year}`;
            if (semester) url += `&semester=${semester}`;
            if (scholarshipType) url += `&type=${encodeURIComponent(scholarshipType)}`;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    updateCharts(data);
                });
        });

        function updateCharts(data) {
            // Calculate totals for percentages
            const total = (data.claimedCount || 0) + (data.pendingCount || 0) + (data.notClaimedCount || 0);
            const claimedPct = total > 0 ? Math.round((data.claimedCount / total) * 100) : 0;
            const pendingPct = total > 0 ? Math.round((data.pendingCount / total) * 100) : 0;
            const notClaimedPct = total > 0 ? Math.round((data.notClaimedCount / total) * 100) : 0;

            // Year & Semester Chart with percentages
            const semesterData = data.bySemester || {};
            const semesterLabels = Object.keys(semesterData);
            const semesterValues = semesterLabels.map(k => semesterData[k].count);
            const semesterTotal = semesterValues.reduce((a, b) => a + b, 0) || 1;
            const semesterPercentages = semesterValues.map(v => Math.round((v / semesterTotal) * 100));

            const ctx1 = document.getElementById('yearSemesterChart').getContext('2d');
            if (yearSemesterChart) yearSemesterChart.destroy();
            yearSemesterChart = new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: semesterLabels.map((label, idx) => `${label}\n(${semesterPercentages[idx]}%)`),
                    datasets: [{
                        label: 'Claims (%)',
                        data: semesterPercentages,
                        backgroundColor: 'rgba(198, 40, 40, 0.8)',
                        borderColor: '#C62828',
                        borderWidth: 2,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    indexAxis: 'x',
                    plugins: {
                        legend: { display: true, labels: { padding: 15 } },
                        datalabels: {
                            display: true,
                            anchor: 'end',
                            align: 'top',
                            formatter: function(value) { return value + '%'; }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: { callback: function(value) { return value + '%'; } }
                        }
                    }
                }
            });

            // Scholarship Type Chart with percentages in legend
            const typeData = data.byCategory || {};
            const typeLabels = Object.keys(typeData);
            const typeValues = typeLabels.map(k => typeData[k].count);
            const typeTotal = typeValues.reduce((a, b) => a + b, 0) || 1;
            const typePercentages = typeValues.map(v => Math.round((v / typeTotal) * 100));
            const colors = ['#C62828', '#E63946', '#F77F88', '#D62828', '#A91F1F', '#8B1A1A'];

            const ctx2 = document.getElementById('scholarshipTypeChart').getContext('2d');
            if (scholarshipTypeChart) scholarshipTypeChart.destroy();
            scholarshipTypeChart = new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: typeLabels.map((label, idx) => `${label}\n${typePercentages[idx]}%`),
                    datasets: [{
                        data: typePercentages,
                        backgroundColor: colors.slice(0, typeLabels.length),
                        borderColor: 'white',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { padding: 20, font: { size: 12, weight: 'bold' } }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed + '%';
                                }
                            }
                        }
                    }
                }
            });

            // Update stats with percentages
            document.getElementById('totalClaimsCount').textContent = total;
            document.getElementById('claimedCount').textContent = `${data.claimedCount} (${claimedPct}%)`;
            document.getElementById('claimedDetail').textContent = `${data.claimedCount} (${claimedPct}%)`;
            document.getElementById('pendingCount').textContent = `${data.pendingCount} (${pendingPct}%)`;
            document.getElementById('pendingDetail').textContent = `${data.pendingCount} (${pendingPct}%)`;
            document.getElementById('notClaimedCount').textContent = `${data.notClaimedCount} (${notClaimedPct}%)`;
            document.getElementById('notClaimedDetail').textContent = `${data.notClaimedCount} (${notClaimedPct}%)`;
        }

        // Initial load
        loadScholarshipTypes();
        document.getElementById('applyFilters').click();
    </script>
    @endpush
@endsection
