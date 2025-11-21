@extends('layouts.admin')

@section('title', 'Scholars - ScholarStreet')

@section('content')
    <div class="bg-[#d10000] text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2"> ScholarStreet - BSU Scholarship Management</h1>
        <p class="text-red-100">Professional Scholar Management System</p>
        <p class="mt-2 text-sm">Total Scholars: <span class="font-semibold">{{ $scholars->total() ?? 0 }}</span></p>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-sm">
        <div class="flex flex-wrap gap-3 mb-6">
            <a href="{{ route('scholars.create') }}" class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] text-white text-sm font-medium px-4 py-2 rounded-md"> Add New Scholar</a>
            <a href="{{ route('scholars.import') }}" class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] text-white text-sm font-medium px-4 py-2 rounded-md"> 📊 Bulk Import</a>
            <a href="{{ route('notifications.create') }}" class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] text-white text-sm font-medium px-4 py-2 rounded-md"> Send Notification</a>
        </div>

        <h2 class="text-xl font-semibold mb-4 flex items-center gap-2"> Current Scholars</h2>
        @if($scholars->count() > 0)
            <div class="space-y-3">
                @foreach($scholars as $scholar)
                    <div class="border border-gray-200 rounded-md p-4 bg-gray-50 hover:bg-gray-100 transition">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="space-y-1 text-sm">
                                <div class="font-semibold text-[#d10000] flex items-center gap-1">👤 <a href="{{ route('scholars.show', $scholar) }}" class="hover:underline">{{ $scholar->full_name }}</a></div>
                                <div>🆔 <span class="font-medium">Student ID:</span> {{ $scholar->student_id }}</div>
                                <div>📚 <span class="font-medium">Course:</span> {{ $scholar->course }}</div>
                                <div>🎓 <span class="font-medium">Scholarship:</span> {{ $scholar->scholarship_type ?? '—' }} - ₱{{ number_format($scholar->scholarship_amount, 2) }}</div>
                                <div>✉ <span class="font-medium">Email:</span> {{ $scholar->email }}</div>
                                <div>📱 <span class="font-medium">Contact:</span> {{ $scholar->contact_number ?? 'Not provided' }}</div>
                            </div>
                            <div class="mt-3 md:mt-0">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                    @if($scholar->status === 'active') bg-green-100 text-green-700
                                    @elseif($scholar->status === 'graduated') bg-blue-100 text-blue-700
                                    @elseif($scholar->status === 'suspended') bg-yellow-100 text-yellow-800
                                    @else bg-gray-200 text-gray-700 @endif">
                                    {{ ucfirst($scholar->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $scholars->links() }}</div>
        @else
            <div class="text-center py-16">
                <h3 class="text-lg font-semibold mb-2"> Ready to Add Your First Scholar!</h3>
                <p class="text-gray-600 mb-4">Your ScholarStreet system is set up and ready to manage BSU scholars.</p>
                <a href="{{ route('scholars.create') }}" class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] text-white text-sm font-medium px-5 py-2 rounded-md"> Add First Scholar</a>
            </div>
        @endif
    </div>
@endsection