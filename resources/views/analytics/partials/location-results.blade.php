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
        @php
            $uniqueCities = $scholars->whereNotNull('city')->pluck('city')->unique()->count();
        @endphp
        <div class="text-3xl font-bold text-yellow-600 mb-1">{{ $uniqueCities }}</div>
        <div class="text-sm font-medium text-gray-600">🏙️ Cities/Municipalities</div>
    </div>
    <div class="bg-white p-6 rounded-lg border-l-4 border-blue-600 shadow-sm">
        <div class="text-3xl font-bold text-blue-600 mb-1">₱{{ number_format($scholars->sum('scholarship_amount'), 0) }}</div>
        <div class="text-sm font-medium text-gray-600">💰 Total Scholarships</div>
    </div>
</div>

<!-- All Scholars List -->
@if($scholars->count() > 0)
    <div class="mb-12">
        <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">👥 All Scholars</h2>
        <div class="space-y-3">
            @foreach($scholars as $scholar)
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex-1">
                        <div class="font-medium text-gray-800">{{ $scholar->first_name }} {{ $scholar->last_name }}</div>
                        <div class="text-sm text-gray-600 mt-1">
                            <span class="inline-flex items-center gap-1">🆔 {{ $scholar->student_id }}</span>
                            <span class="mx-2 text-gray-300">|</span>
                            <span class="inline-flex items-center gap-1">🎓 {{ $scholar->scholarship_type ?? 'N/A' }}</span>
                        </div>
                        <div class="text-sm text-gray-600 mt-1">
                            <span class="inline-flex items-center gap-1">📚 {{ $scholar->course ?? 'N/A' }}</span>
                            <span class="mx-2 text-gray-300">|</span>
                            <span class="inline-flex items-center gap-1">📅 Year {{ $scholar->year_level ?? 'N/A' }}</span>
                        </div>
                        @if($scholar->address)
                            <div class="text-sm text-gray-500 mt-1">
                                📍 {{ $scholar->address }}
                                @if($scholar->city)
                                    • {{ $scholar->city }}
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col items-end gap-2">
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
                            <span class="inline-block px-2 py-1 text-xs bg-gray-50 text-gray-500 rounded">📍 No Location</span>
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
