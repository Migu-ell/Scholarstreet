@extends('layouts.admin')

@section('title', 'Location Analytics')

@section('content')
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-lg p-8 mb-8 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">🗺️ Scholar Location Analytics</h1>
        <p class="text-emerald-100">Geographic Distribution, Search & Export (OpenStreetMap Geocoding)</p>
    </div>

    <!-- Search & Export Controls -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="flex flex-col md:flex-row gap-4 items-end">
            <!-- Search Input -->
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">🔍 Search Location</label>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by city, province, or address (e.g., Manila, Quezon City)..."
                    value="{{ $searchTerm ?? '' }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
                <p class="text-xs text-gray-500 mt-1">Results update automatically as you type</p>
            </div>

            <!-- Export Button -->
            <div>
                <button
                    id="exportBtn"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-md font-medium whitespace-nowrap"
                >
                    📥 Export / Print
                </button>
            </div>
        </div>

        <!-- Results Count -->
        <div id="resultsCount" class="mt-4 text-sm text-gray-600">
            <strong>Showing:</strong> <span id="countText">{{ $scholars->count() }} scholars with location data</span>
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
                            <input type="radio" name="format" value="pdf" checked class="text-emerald-600">
                            <span>📄 PDF / Print</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="format" value="excel" class="text-emerald-600">
                            <span>📊 Excel (CSV)</span>
                        </label>
                    </div>
                </div>

                <!-- Column Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Select Columns to Export</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="name" checked class="text-emerald-600">
                            <span class="text-sm">Full Name</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="student_id" class="text-emerald-600">
                            <span class="text-sm">Student ID</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="email" checked class="text-emerald-600">
                            <span class="text-sm">Email</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="phone" checked class="text-emerald-600">
                            <span class="text-sm">Phone Number</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="location" checked class="text-emerald-600">
                            <span class="text-sm">Full Address</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="city" class="text-emerald-600">
                            <span class="text-sm">City</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="province" class="text-emerald-600">
                            <span class="text-sm">Province</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="scholarship_type" class="text-emerald-600">
                            <span class="text-sm">Scholarship Type</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="scholarship_amount" class="text-emerald-600">
                            <span class="text-sm">Amount</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="status" class="text-emerald-600">
                            <span class="text-sm">Status</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="columns[]" value="coordinates" class="text-emerald-600">
                            <span class="text-sm">Coordinates</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 justify-end">
                    <button type="button" id="cancelExport" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md font-medium">
                        Generate Export
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Content Area (will be updated via AJAX for search) -->
    <div id="contentArea">
        @include('analytics.partials.location-results', ['scholars' => $scholars, 'scholarsByRegion' => $scholarsByRegion])
    </div>

    <div class="flex flex-wrap gap-3 mt-10">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-md">🏠 Dashboard</a>
        <a href="{{ route('scholars.index') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-md">👥 View Scholars</a>
        <a href="{{ route('scholars.create') }}" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md">➕ Add Scholar</a>
    </div>

    <script>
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
            }, 800); // Increased debounce to 800ms - wait longer before searching
        });

        async function performSearch(query) {
            try {
                // Compare with current URL search parameter
                const currentSearch = new URLSearchParams(window.location.search).get('search') || '';
                
                // Only reload if the search actually changed
                if (query === currentSearch) {
                    return; // Don't reload if search hasn't changed
                }

                const url = new URL(window.location.href);
                
                // If query is empty, remove the search parameter
                if (query === '') {
                    url.searchParams.delete('search');
                } else {
                    url.searchParams.set('search', query);
                }

                // Reload page to show filtered results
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

        // Close modal on background click
        exportModal.addEventListener('click', (e) => {
            if (e.target === exportModal) {
                exportModal.classList.add('hidden');
            }
        });
    </script>
@endsection
