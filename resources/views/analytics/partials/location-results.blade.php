<!-- API Integration Info -->
<div class="bg-emerald-50 border border-emerald-200 rounded-lg p-6 mb-8">
    <h3 class="font-semibold text-emerald-700 mb-1 flex items-center gap-2">🌍 Third API Integration: OpenStreetMap Nominatim Geocoding</h3>
    <p class="text-emerald-800 text-sm leading-relaxed">This page demonstrates our third API integration using OpenStreetMap's free Nominatim geocoding service to convert scholar addresses into precise coordinates and analyze geographic distribution patterns.</p>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-lg border-l-4 border-emerald-600 shadow-sm">
        <div class="text-3xl font-bold text-emerald-600 mb-1">{{ $scholars->count() }}</div>
        <div class="text-sm font-medium text-gray-600">📍 Scholars with Location Data</div>
    </div>
    <div class="bg-white p-6 rounded-lg border-l-4 border-emerald-600 shadow-sm">
        <div class="text-3xl font-bold text-emerald-600 mb-1">{{ count($scholarsByRegion) }}</div>
        <div class="text-sm font-medium text-gray-600">🏞️ Different Regions</div>
    </div>
    <div class="bg-white p-6 rounded-lg border-l-4 border-emerald-600 shadow-sm">
        <div class="text-3xl font-bold text-emerald-600 mb-1">₱{{ number_format($scholars->sum('scholarship_amount'), 2) }}</div>
        <div class="text-sm font-medium text-gray-600">💰 Total Mapped Scholarships</div>
    </div>
</div>

@if(count($scholarsByRegion) > 0)
    <div class="mb-12">
        <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">📍 Geographic Distribution by Region</h2>
        @foreach($scholarsByRegion as $regionName => $regionData)
            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <span class="text-lg font-semibold text-gray-800">{{ $regionName }}</span>
                    <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                        <span class="flex items-center gap-1">👥 {{ $regionData['count'] }} scholars</span>
                        <span class="flex items-center gap-1">💰 ₱{{ number_format($regionData['total_scholarship_amount'], 2) }}</span>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                    @foreach($regionData['scholars'] as $scholar)
                        <div class="bg-gray-50 px-4 py-3 rounded border-l-4 border-emerald-600">
                            <div class="font-medium text-gray-800">{{ $scholar['name'] }}</div>
                            <div class="text-xs text-gray-600 mt-1">{{ $scholar['student_id'] }} • ₱{{ number_format($scholar['amount'], 2) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif

@if($scholars->count() > 0)
    <div class="mb-12">
        <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">🧭 Scholar Coordinates (Geocoded Data)</h2>
        <div class="space-y-4">
            @foreach($scholars as $scholar)
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-gray-200 rounded-lg p-4">
                    <div class="flex-1">
                        <div class="font-medium text-gray-800">{{ $scholar->first_name }} {{ $scholar->last_name }}</div>
                        <div class="text-sm text-gray-600 mt-1">
                            📍 {{ $scholar->address }}
                            @if($scholar->city || $scholar->province)
                                <br>🏙️ {{ $scholar->city }}{{ $scholar->city && $scholar->province ? ', ' : '' }}{{ $scholar->province }}
                            @endif
                        </div>
                    </div>
                    <div class="text-xs font-mono text-emerald-700 bg-emerald-50 rounded px-3 py-2">
                        Lat: {{ number_format($scholar->latitude, 6) }}<br>
                        Lng: {{ number_format($scholar->longitude, 6) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if($scholars->count() == 0)
    <div class="bg-white border border-dashed border-gray-300 rounded-lg p-10 text-center mb-12">
        <h3 class="text-lg font-semibold mb-2">📍 No Location Data Found</h3>
        <p class="text-sm text-gray-600 max-w-xl mx-auto">
            @if(isset($searchTerm) && $searchTerm)
                No scholars found matching "{{ $searchTerm }}". Try a different search term or clear your search.
            @else
                Add scholars with addresses to see geographic analytics. The system will automatically geocode their addresses using the OpenStreetMap API.
            @endif
        </p>
    </div>
@endif