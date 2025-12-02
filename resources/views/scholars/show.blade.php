@extends('layouts.admin')

@section('title', $scholar->full_name . ' - Scholar Details')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb-modern mb-8">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('scholars.index') }}">Scholars</a>
    <span class="active">{{ $scholar->full_name }}</span>
</div>


<!-- Page Header -->
<div class="mb-8">
    <h1 class="heading-primary flex items-center gap-3 mb-3">
        <i class="fas fa-user text-red-600"></i>
        {{ $scholar->full_name }}
    </h1>
    <div class="flex items-center gap-4 flex-wrap">
        <div class="badge-{{ $scholar->status == 'active' ? 'success' : ($scholar->status == 'graduated' ? 'info' : 'warning') }}">
            <i class="fas fa-{{ $scholar->status == 'active' ? 'check-circle' : ($scholar->status == 'graduated' ? 'certificate' : 'exclamation-circle') }} mr-1"></i>
            {{ ucfirst($scholar->status) }}
        </div>
        <span class="text-gray-600 text-sm">Student ID: <strong>{{ $scholar->student_id }}</strong></span>
        <span class="text-gray-600 text-sm">Amount: <strong class="text-red-600">₱{{ number_format($scholar->scholarship_amount, 2) }}</strong></span>
    </div>
</div>

<!-- Action Buttons -->
<div class="flex flex-wrap gap-2 mb-8">
    <a href="{{ route('scholars.edit', $scholar) }}" class="btn-primary">
        <i class="fas fa-edit"></i>Edit Scholar
    </a>
    <a href="{{ route('notifications.create') }}" class="btn-secondary">
        <i class="fas fa-envelope"></i>Send Notification
    </a>
    @if(!$scholar->latitude || !$scholar->longitude)
        <form action="{{ route('scholars.retry-geocoding', $scholar) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-secondary" title="This scholar has no location data. Click to retry geocoding their address.">
                <i class="fas fa-map-marker-alt"></i>Fix Location
            </button>
        </form>
    @endif
    @if($scholar->status == 'active')
        <form action="{{ route('scholars.graduate', $scholar) }}" method="POST" id="graduateForm" style="display: inline;">
            @csrf
            @method('PATCH')
            <button type="button" onclick="confirmGraduate()" class="btn-success">
                <i class="fas fa-graduation-cap"></i>Mark as Graduated
            </button>
        </form>
    @endif
    <form action="{{ route('scholars.destroy', $scholar) }}" method="POST" id="deleteScholarForm" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="button" onclick="confirmDeleteScholar()" class="btn-danger">
            <i class="fas fa-trash"></i>Delete Scholar
        </button>
    </form>
</div>

<!-- Information Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <!-- Personal Information -->
    <div class="card-modern p-6">
        <div class="flex items-center gap-2 mb-4 pb-4 border-b border-gray-200">
            <i class="fas fa-id-card text-red-600 text-lg"></i>
            <h3 class="text-lg font-semibold">Personal Information</h3>
        </div>
        <div class="space-y-5">
            <div>
                <span class="text-sm text-gray-600 font-medium block mb-1">Full Name</span>
                <p class="font-semibold text-gray-900">{{ $scholar->full_name }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-600 font-medium block mb-1">Student ID</span>
                <p class="font-mono text-gray-900">{{ $scholar->student_id }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-600 font-medium block mb-1">Email Address</span>
                <p class="text-blue-600 break-all">
                    <a href="mailto:{{ $scholar->email }}">{{ $scholar->email }}</a>
                </p>
            </div>
            <div>
                <span class="text-sm text-gray-600 font-medium block mb-1">Phone Number</span>
                <p class="text-gray-900">{{ $scholar->contact_number ?? 'N/A' }}</p>
            </div>
            @if($scholar->address)
                <div>
                    <span class="text-sm text-gray-600 font-medium block mb-1">Address</span>
                    <p class="text-gray-900">{{ $scholar->address }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Academic Information -->
    <div class="card-modern p-6">
        <div class="flex items-center gap-2 mb-4 pb-4 border-b border-gray-200">
            <i class="fas fa-book text-red-600 text-lg"></i>
            <h3 class="text-lg font-semibold">Academic Information</h3>
        </div>
        <div class="space-y-5">
            <div>
                <span class="text-sm text-gray-600 font-medium block mb-1">Course/Program</span>
                <p class="font-semibold text-gray-900">{{ $scholar->course }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-600 font-medium block mb-1">Year Level</span>
                <p class="font-semibold text-gray-900">
                    {{ $scholar->year_level }}{{ $scholar->year_level == 1 ? 'st' : ($scholar->year_level == 2 ? 'nd' : ($scholar->year_level == 3 ? 'rd' : 'th')) }} Year
                </p>
            </div>
            <div>
                <span class="text-sm text-gray-600 font-medium block mb-1">Scholarship Start Date</span>
                <p class="text-gray-900">{{ $scholar->start_date->format('F j, Y') }}</p>
            </div>
            @if($scholar->end_date)
                <div>
                    <span class="text-sm text-gray-600 font-medium block mb-1">End Date</span>
                    <p class="text-gray-900">{{ $scholar->end_date->format('F j, Y') }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Scholarship Information -->
<div class="card-modern p-6 mb-6">
    <div class="flex items-center gap-2 mb-4 pb-4 border-b border-gray-200">
        <i class="fas fa-medal text-red-600 text-lg"></i>
        <h3 class="text-lg font-semibold">Scholarship Information</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-red-50 to-red-100 p-4 rounded-lg">
            <span class="text-sm text-gray-600 font-medium block mb-1">Scholarship Type</span>
            <p class="font-semibold text-lg text-red-700">{{ $scholar->scholarship_type ?? 'N/A' }}</p>
        </div>
        <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg">
            <span class="text-sm text-gray-600 font-medium block mb-1">Monthly Amount</span>
            <p class="font-bold text-lg text-green-700">₱{{ number_format($scholar->scholarship_amount, 2) }}</p>
        </div>
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg">
            <span class="text-sm text-gray-600 font-medium block mb-1">Status</span>
            <p class="font-semibold text-lg {{ $scholar->status == 'active' ? 'text-green-700' : ($scholar->status == 'graduated' ? 'text-blue-700' : 'text-yellow-700') }}">{{ ucfirst($scholar->status) }}</p>
        </div>
    </div>
</div>

<!-- Notes -->
@if($scholar->notes)
    <div class="card-modern p-6 mb-6">
        <div class="flex items-center gap-2 mb-4 pb-4 border-b border-gray-200">
            <i class="fas fa-sticky-note text-red-600 text-lg"></i>
            <h3 class="text-lg font-semibold">Additional Notes</h3>
        </div>
        <p class="text-gray-700 leading-relaxed">{{ $scholar->notes }}</p>
    </div>
@endif

<!-- Notifications History -->
@if($notifications->count() > 0)
    <div class="card-modern p-6" x-data="{ expanded: false }">
        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-2">
                <i class="fas fa-envelope text-red-600 text-lg"></i>
                <h3 class="text-lg font-semibold">Recent Notifications</h3>
                <span class="bg-gray-200 text-gray-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $notifications->count() }}</span>
            </div>
            @if($notifications->count() > 3)
            <button @click="expanded = !expanded" class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-1">
                <span x-text="expanded ? 'Show Less' : 'Show All {{ $notifications->count() }}'"></span>
                <i class="fas" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
            </button>
            @endif
        </div>
        <div class="space-y-3">
            @foreach($notifications as $index => $notification)
                <div class="flex gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200" 
                     x-show="expanded || {{ $index }} < 3"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0">
                    <div class="flex-shrink-0">
                        <span class="badge-{{ $notification->status == 'sent' ? 'success' : ($notification->status == 'pending' ? 'warning' : 'danger') }}">
                            <i class="fas fa-{{ $notification->status == 'sent' ? 'check' : ($notification->status == 'pending' ? 'clock' : 'times') }}"></i>
                        </span>
                    </div>
                    <div class="flex-grow">
                        <p class="font-semibold text-gray-900">{{ $notification->subject }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($notification->message, 100) }}</p>
                        <div class="flex gap-3 mt-2 text-xs text-gray-500">
                            <span><i class="fas fa-{{ $notification->type == 'email' ? 'envelope' : 'sms' }} mr-1"></i>{{ ucfirst($notification->type) }}</span>
                            <span><i class="fas fa-calendar mr-1"></i>{{ $notification->created_at->format('M j, Y g:i A') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="card-modern p-6 bg-blue-50 border border-blue-200">
        <div class="flex items-center gap-2 mb-2">
            <i class="fas fa-info-circle text-blue-600"></i>
            <h3 class="text-lg font-semibold text-blue-900">No Notifications</h3>
        </div>
        <p class="text-blue-700">No notifications have been sent to this scholar yet.</p>
    </div>
@endif

@endsection

@section('scripts')
<script>
    function confirmGraduate() {
        showConfirm(
            'Mark this scholar as graduated?',
            'Confirm Graduation',
            'Yes, Graduate',
            'Cancel',
            'question'
        ).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('graduateForm').submit();
            }
        });
    }

    function confirmDeleteScholar() {
        confirmDelete('Delete this scholar? This cannot be undone.', 'Delete Scholar').then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteScholarForm').submit();
            }
        });
    }
</script>
@endsection
