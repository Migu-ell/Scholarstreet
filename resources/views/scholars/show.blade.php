@extends('layouts.admin')

@section('title', $scholar->full_name . ' - Scholar Details')

@section('content')
    <div class="bg-blue-600 text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">👤 {{ $scholar->full_name }}</h1>
    <p class="text-blue-100">Scholar Details - {{ optional($scholar->scholarshipType)->name ?? 'N/A' }}</p>
        <p class="mt-2 text-sm">Status: <span class="font-semibold @if($scholar->status=='active') text-green-200 @elseif($scholar->status=='graduated') text-white @elseif($scholar->status=='suspended') text-yellow-200 @endif">{{ ucfirst($scholar->status) }}</span></p>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-sm">
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3 mb-8">
            <a href="{{ route('scholars.index') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-md">📋 All Scholars</a>
            <a href="{{ route('scholars.edit', $scholar) }}" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md">✏️ Edit Scholar</a>
            <a href="{{ route('notifications.create') }}" class="inline-flex items-center gap-1 bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium px-4 py-2 rounded-md">📧 Send Notification</a>
            @if($scholar->status == 'active')
                <form action="{{ route('scholars.graduate', $scholar) }}" method="POST" onsubmit="return confirm('Mark this scholar as graduated?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-md">🎓 Mark as Graduated</button>
                </form>
            @endif
            <form action="{{ route('scholars.destroy', $scholar) }}" method="POST" onsubmit="return confirm('Delete this scholar? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-md">🗑️ Delete Scholar</button>
            </form>
        </div>

        <!-- Scholar Information Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
            <!-- Personal Information -->
            <div class="bg-gray-50 p-5 rounded-lg border-l-4 border-blue-600">
                <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">👤 Personal Information</h3>
                <div class="text-sm text-gray-600 mb-2 font-semibold">Full Name</div>
                <div class="mb-4">{{ $scholar->full_name }}</div>
                <div class="text-sm text-gray-600 mb-2 font-semibold">Student ID</div>
                <div class="mb-4">{{ $scholar->student_id }}</div>
                <div class="text-sm text-gray-600 mb-2 font-semibold">Email Address</div>
                <div class="mb-4">{{ $scholar->email }}</div>
                <div class="text-sm text-gray-600 mb-2 font-semibold">Phone Number</div>
                <div class="mb-2">{{ $scholar->contact_number ?? 'N/A' }}</div>
            </div>

            <!-- Academic Information -->
            <div class="bg-gray-50 p-5 rounded-lg border-l-4 border-blue-600">
                <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">📚 Academic Information</h3>
                <div class="text-sm text-gray-600 mb-2 font-semibold">Course/Program</div>
                <div class="mb-4">{{ $scholar->course }}</div>
                <div class="text-sm text-gray-600 mb-2 font-semibold">Year Level</div>
                <div class="mb-4">{{ $scholar->year_level }}{{ $scholar->year_level == 1 ? 'st' : ($scholar->year_level == 2 ? 'nd' : ($scholar->year_level == 3 ? 'rd' : 'th')) }} Year</div>
                <div class="text-sm text-gray-600 mb-2 font-semibold">Start Date</div>
                <div class="mb-4">{{ $scholar->start_date->format('F j, Y') }}</div>
                @if($scholar->end_date)
                    <div class="text-sm text-gray-600 mb-2 font-semibold">End Date</div>
                    <div class="mb-2">{{ $scholar->end_date->format('F j, Y') }}</div>
                @endif
            </div>
        </div>

        <!-- Scholarship Information -->
        <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-blue-600 mb-10">
            <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">🎓 Scholarship Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <div class="text-sm text-gray-600 mb-1 font-semibold">Scholarship Type</div>
                    <div>{{ optional($scholar->scholarshipType)->name ?? 'N/A' }}</div>
                </div>
                <div>
                    <div class="text-sm text-gray-600 mb-1 font-semibold">Amount</div>
                    <div class="text-lg font-bold text-green-600">₱{{ number_format($scholar->scholarship_amount, 2) }}</div>
                </div>
                <div>
                    <div class="text-sm text-gray-600 mb-1 font-semibold">Status</div>
                    <div class="font-semibold @if($scholar->status=='active') text-green-600 @elseif($scholar->status=='graduated') text-blue-600 @elseif($scholar->status=='suspended') text-yellow-600 @endif">{{ ucfirst($scholar->status) }}</div>
                </div>
            </div>
        </div>

        <!-- Legacy document requirements section removed -->

        @if($scholar->notes)
        <!-- Notes -->
        <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-blue-600 mb-10">
            <h3 class="font-semibold text-lg mb-2 flex items-center gap-2">📝 Additional Notes</h3>
            <div class="text-sm leading-relaxed">{{ $scholar->notes }}</div>
        </div>
        @endif

        <!-- Notifications History -->
        @if($notifications->count() > 0)
            <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-blue-600">
                <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">📨 Recent Notifications Received</h3>
                <div class="divide-y divide-gray-200">
                    @foreach($notifications as $notification)
                        <div class="py-4 text-sm">
                            <strong class="block mb-1">{{ $notification->subject }}</strong>
                            <p class="text-gray-600 mb-1">{{ Str::limit($notification->message, 100) }}</p>
                            <div class="text-gray-500 text-xs flex flex-wrap gap-2">
                                <span>📧 {{ ucfirst($notification->type) }}</span>
                                <span>• {{ $notification->created_at->format('M j, Y g:i A') }}</span>
                                <span>• {{ ucfirst($notification->status) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-blue-600">
                <h3 class="font-semibold text-lg mb-2 flex items-center gap-2">📨 Notifications</h3>
                <p class="text-gray-600 text-sm">No notifications sent to this scholar yet.</p>
            </div>
        @endif
    </div>
@endsection