@extends('layouts.admin')

@section('content')
<div class="p-6" x-data="claimsManager()">
    <div class="mb-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Scholarship Claims Tracking</h1>
                <p class="text-gray-600">
                    {{ $currentSemester == 1 ? '1st' : '2nd' }} Semester, A.Y. {{ $currentYear }}-{{ $currentYear + 1 }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    Tracking since {{ \Carbon\Carbon::parse($trackingStartDate)->format('F Y') }} • Aug-Dec = 1st Sem, Jan-Jun = 2nd Sem
                </p>
            </div>
            
            <!-- Semester/Year Quick Selector -->
            <div class="flex items-center gap-2">
                <form method="GET" action="{{ route('analytics.claims') }}" class="flex items-center gap-2">
                    <!-- Preserve other filters -->
                    @if(request('year_level'))<input type="hidden" name="year_level" value="{{ request('year_level') }}">@endif
                    @if(request('course'))<input type="hidden" name="course" value="{{ request('course') }}">@endif
                    @if(request('scholarship_type'))<input type="hidden" name="scholarship_type" value="{{ request('scholarship_type') }}">@endif
                    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                    
                    <select name="academic_year" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $currentYear == $year ? 'selected' : '' }}>
                                A.Y. {{ $year }}-{{ $year + 1 }}
                            </option>
                        @endforeach
                    </select>
                    
                    <select name="semester" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                        <option value="1" {{ $currentSemester == 1 ? 'selected' : '' }}>1st Semester</option>
                        <option value="2" {{ $currentSemester == 2 ? 'selected' : '' }}>2nd Semester</option>
                    </select>
                </form>
                
                <!-- Export Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Export
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border z-10">
                        <a href="{{ route('analytics.claims.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" 
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-t-lg">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                Export as PDF
                            </span>
                        </a>
                        <a href="{{ route('analytics.claims.export', array_merge(request()->query(), ['format' => 'excel'])) }}" 
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-b-lg">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Export as CSV
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Claimed</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['claimed'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2">₱{{ number_format($stats['total_claimed_amount'], 2) }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Not Claimed</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['not_claimed'] }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2">₱{{ number_format($stats['total_unclaimed_amount'], 2) }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Scholars</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['claimed'] + $stats['not_claimed'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Claim Rate</p>
                    @php
                        $total = $stats['claimed'] + $stats['not_claimed'];
                        $rate = $total > 0 ? round(($stats['claimed'] / $total) * 100) : 0;
                    @endphp
                    <p class="text-2xl font-bold text-purple-600">{{ $rate }}%</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
            <!-- Progress bar -->
            <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                <div class="bg-purple-600 h-2 rounded-full transition-all duration-500" style="width: {{ $rate }}%"></div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow mb-6 p-4">
        <form method="GET" action="{{ route('analytics.claims') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Year Level</label>
                <select name="year_level" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Year Levels</option>
                    @foreach($yearLevels as $level)
                        <option value="{{ $level }}" {{ $filterYearLevel == $level ? 'selected' : '' }}>{{ $level }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Course</label>
                <select name="course" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course }}" {{ $filterCourse == $course ? 'selected' : '' }}>{{ $course }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Scholarship Type</label>
                <select name="scholarship_type" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Types</option>
                    @foreach($scholarshipTypes as $type)
                        <option value="{{ $type }}" {{ $filterScholarshipType == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Status</option>
                    <option value="claimed" {{ $filterStatus == 'claimed' ? 'selected' : '' }}>Claimed</option>
                    <option value="not_claimed" {{ $filterStatus == 'not_claimed' ? 'selected' : '' }}>Not Claimed</option>
                </select>
            </div>
            
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 bg-red-700 text-white rounded-lg hover:bg-red-800 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                </button>
                <a href="{{ route('analytics.claims') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Pie Chart -->
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Claim Status Distribution</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="claimPieChart"></canvas>
            </div>
        </div>

        <!-- By Scholarship Type -->
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Claims by Scholarship Type</h3>
            <div class="space-y-3 max-h-64 overflow-y-auto">
                @forelse($byScholarshipType as $type => $data)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-medium text-gray-800 text-sm">{{ $type }}</span>
                            <span class="text-sm text-gray-500">{{ $data['claimed'] }}/{{ $data['total'] }} claimed</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php $pct = $data['total'] > 0 ? ($data['claimed'] / $data['total']) * 100 : 0; @endphp
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No scholarship types found</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Scholars Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Scholar Claims List</h3>
            
            <!-- Bulk Actions -->
            <div class="flex items-center gap-3" x-show="selectedIds.length > 0" x-transition>
                <span class="text-sm text-gray-600">
                    <span x-text="selectedIds.length"></span> selected
                </span>
                <button @click="bulkUpdate('claimed')" 
                        class="px-3 py-1.5 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition">
                    Mark as Claimed
                </button>
                <button @click="bulkUpdate('not_claimed')" 
                        class="px-3 py-1.5 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition">
                    Mark as Not Claimed
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">
                            <input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Year Level</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Scholarship</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($scholars as $scholar)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <input type="checkbox" 
                                       value="{{ $scholar['id'] }}" 
                                       @change="toggleSelection({{ $scholar['id'] }})"
                                       :checked="selectedIds.includes({{ $scholar['id'] }})"
                                       class="scholar-checkbox rounded border-gray-300">
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $scholar['student_id'] }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $scholar['full_name'] }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $scholar['course'] ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $scholar['year_level'] ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $scholar['scholarship_type'] ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">₱{{ number_format($scholar['scholarship_amount'] ?? 0, 2) }}</td>
                            <td class="px-4 py-3">
                                @if($scholar['claim_status'] === 'claimed')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                        Claimed
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                        Not Claimed
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                No scholars found matching the filters
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div x-show="loading" x-transition class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 flex items-center gap-3">
            <svg class="animate-spin h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-gray-700">Updating...</span>
        </div>
    </div>
</div>

<script>
function claimsManager() {
    return {
        selectedIds: [],
        loading: false,
        
        toggleSelection(id) {
            const index = this.selectedIds.indexOf(id);
            if (index === -1) {
                this.selectedIds.push(id);
            } else {
                this.selectedIds.splice(index, 1);
            }
        },
        
        toggleAll(event) {
            if (event.target.checked) {
                this.selectedIds = Array.from(document.querySelectorAll('.scholar-checkbox'))
                    .map(cb => parseInt(cb.value));
            } else {
                this.selectedIds = [];
            }
            
            document.querySelectorAll('.scholar-checkbox').forEach(cb => {
                cb.checked = event.target.checked;
            });
        },
        
        async bulkUpdate(status) {
            if (this.selectedIds.length === 0) return;
            
            const result = await showConfirm(
                `Are you sure you want to mark ${this.selectedIds.length} scholar(s) as ${status.replace('_', ' ')}?`,
                'Confirm Status Update',
                'Yes, Update',
                'Cancel',
                'question'
            );
            
            if (!result.isConfirmed) return;
            
            this.loading = true;
            
            try {
                const response = await fetch('{{ route("claims.bulk-update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        scholar_ids: this.selectedIds,
                        status: status,
                        year: {{ $currentYear }},
                        semester: {{ $currentSemester }}
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.reload();
                } else {
                    showError(data.message || 'Failed to update', 'Update Failed');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('An error occurred while updating', 'Error');
            } finally {
                this.loading = false;
            }
        }
    }
}

// Initialize Chart
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('claimPieChart');
    if (ctx) {
        const claimed = {{ $stats['claimed'] }};
        const notClaimed = {{ $stats['not_claimed'] }};
        
        // Only create chart if there's data
        if (claimed > 0 || notClaimed > 0) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Claimed', 'Not Claimed'],
                    datasets: [{
                        data: [claimed, notClaimed],
                        backgroundColor: ['#22c55e', '#ef4444'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        } else {
            // Show "No data" message
            ctx.parentElement.innerHTML = '<div class="flex items-center justify-center h-full text-gray-400">No claim data yet</div>';
        }
    }
});
</script>
@endsection
