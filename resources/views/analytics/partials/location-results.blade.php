<!-- API Integration Info -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h3 class="font-semibold text-blue-700 mb-1 flex items-center gap-2">🌍 Analytics & Location Tracking</h3>
    <p class="text-blue-800 text-sm leading-relaxed">Comprehensive scholar analytics including geographic distribution, statistical insights, and detailed location tracking using OpenStreetMap Nominatim geocoding service.</p>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-lg border-l-4 border-[#009933] shadow-sm">
        <div class="text-3xl font-bold text-[#009933] mb-1">{{ $scholars->count() }}</div>
        <div class="text-sm font-medium text-gray-600">👥 Total Scholars</div>
    </div>
    <div class="bg-white p-6 rounded-lg border-l-4 border-[#d10000] shadow-sm">
        <div class="text-3xl font-bold text-[#d10000] mb-1">{{ $scholarsWithLocation->count() }}</div>
        <div class="text-sm font-medium text-gray-600">📍 With Location Data</div>
    </div>
    <div class="bg-white p-6 rounded-lg border-l-4 border-yellow-500 shadow-sm">
        <div class="text-3xl font-bold text-yellow-600 mb-1">{{ count($scholarsByRegion) }}</div>
        <div class="text-sm font-medium text-gray-600">🏞️ Different Regions</div>
    </div>
    <div class="bg-white p-6 rounded-lg border-l-4 border-blue-600 shadow-sm">
        <div class="text-3xl font-bold text-blue-600 mb-1">₱{{ number_format($scholarsWithLocation->sum('scholarship_amount'), 0) }}</div>
        <div class="text-sm font-medium text-gray-600">💰 Mapped Scholarships</div>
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
                        <div class="bg-gray-50 px-4 py-3 rounded border-l-4 border-[#009933]">
                            <div class="font-medium text-gray-800">{{ $scholar['name'] }}</div>
                            <div class="text-xs text-gray-600 mt-1">{{ $scholar['student_id'] }} • ₱{{ number_format($scholar['amount'], 2) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif

@if($scholarsWithLocation->count() > 0)
    <div class="mb-12">
        <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">🧭 Scholar Coordinates (Geocoded Data)</h2>
        <div class="space-y-4">
            @foreach($scholarsWithLocation as $scholar)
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
                    <div class="text-xs font-mono text-[#009933] bg-green-50 rounded px-3 py-2">
                        Lat: {{ number_format($scholar->latitude, 6) }}<br>
                        Lng: {{ number_format($scholar->longitude, 6) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- All Scholars List (including those without location) -->
@if($scholars->count() > 0)
    <div class="mb-12">
        <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">👥 All Scholars</h2>
        <div class="space-y-3">
            @foreach($scholars as $scholar)
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex-1">
                        <div class="font-medium text-gray-800">{{ $scholar->first_name }} {{ $scholar->last_name }}</div>
                        <div class="text-sm text-gray-600 mt-1">
                            🆔 {{ $scholar->student_id }} • 📧 {{ $scholar->email }}
                            @if($scholar->address)
                                <br>📍 {{ $scholar->address }}
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                            @if($scholar->status === 'active') bg-green-100 text-green-700
                            @elseif($scholar->status === 'graduated') bg-blue-100 text-blue-700
                            @elseif($scholar->status === 'suspended') bg-yellow-100 text-yellow-800
                            @else bg-gray-200 text-gray-700 @endif">
                            {{ ucfirst($scholar->status) }}
                        </span>
                        @if($scholar->latitude && $scholar->longitude)
                            <span class="inline-block px-2 py-1 text-xs bg-green-50 text-green-700 rounded">📍 Located</span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs bg-gray-50 text-gray-700 rounded">📍 No Location</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if($scholars->count() == 0)
    <div class="bg-white border border-dashed border-gray-300 rounded-lg p-10 text-center mb-12">
        <h3 class="text-lg font-semibold mb-2">📊 No Data Found</h3>
        <p class="text-sm text-gray-600 max-w-xl mx-auto">
            @if(isset($searchTerm) && $searchTerm)
                No scholars found matching "{{ $searchTerm }}". Try a different search term or clear your search.
            @else
                No scholars in the system yet. Add scholars to see analytics and geographic data.
            @endif
        </p>
    </div>
@endif
